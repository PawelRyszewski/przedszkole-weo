<?php
/** JSON-LD is derived exclusively from the visible, structured article content. */
class PogbudSchema
{
    /**
     * Article and FAQPage of an imported article. $context may add what the page shows besides the text:
     * 'image' (absolute URL), 'published' (date), 'publisher' (an Organization node or reference).
     */
    public static function generate(array $page,string $canonical,array $context=[]): array
    {
        if ($canonical==='' || !str_contains($page['content'] ?? '', 'seo-article')) { return []; }
        $dom=new DOMDocument();$previous=libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8"><div>'.($page['content'] ?? '').'</div>',LIBXML_NONET|LIBXML_HTML_NOIMPLIED|LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();libxml_use_internal_errors($previous);$xpath=new DOMXPath($dom);
        $articles=$xpath->query('//div[contains(concat(" ",normalize-space(@class)," ")," seo-article ")]');
        if (!$articles->length) { return []; }
        $text=static fn($value)=>trim(preg_replace('/\s+/u',' ',$value));
        $parts=[];foreach($xpath->query('.//p | .//h2',$articles->item(0)) as $node){$parts[]=$text($node->textContent);}
        $schemas=[['@context'=>'https://schema.org','@type'=>'Article','@id'=>$canonical.'#article','headline'=>$page['title'],'description'=>$page['description'] ?? '', 'inLanguage'=>'pl','url'=>$canonical,'mainEntityOfPage'=>['@type'=>'WebPage','@id'=>$canonical],'articleBody'=>implode(' ',$parts)]];
        if (!empty($context['image'])) { $schemas[0]['image']=[$context['image']]; }
        if (!empty($context['published']) && ($date=date_create((string) $context['published']))) { $schemas[0]['datePublished']=$date->format(DATE_ATOM); }
        if (!empty($context['publisher'])) { $schemas[0]['author']=$context['publisher']; $schemas[0]['publisher']=$context['publisher']; }
        $questions=[];
        foreach($xpath->query('//div[contains(concat(" ",normalize-space(@class)," ")," pdf-faq-item ")]') as $item){
            $heading=$xpath->query('./h2',$item)->item(0);$answers=[];
            foreach($xpath->query('./p',$item) as $answer){$answers[]=$text($answer->textContent);}
            if($heading && $answers){$questions[]=['@type'=>'Question','name'=>$text($heading->textContent),'acceptedAnswer'=>['@type'=>'Answer','text'=>implode(' ',$answers)]];}
        }
        if($questions){$schemas[]=['@context'=>'https://schema.org','@type'=>'FAQPage','@id'=>$canonical.'#faq','mainEntity'=>$questions];}
        return $schemas;
    }

    /** Questions written in page content as .pdf-faq-item blocks (heading h2 or h3, answer paragraphs). */
    public static function contentQuestions(string $html): array
    {
        if (!str_contains($html, 'pdf-faq-item')) { return []; }
        $dom=new DOMDocument();$previous=libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8"><div>'.$html.'</div>',LIBXML_NONET|LIBXML_HTML_NOIMPLIED|LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();libxml_use_internal_errors($previous);$xpath=new DOMXPath($dom);
        $text=static fn($value)=>trim(preg_replace('/\s+/u',' ',$value));$questions=[];
        foreach($xpath->query('//div[contains(concat(" ",normalize-space(@class)," ")," pdf-faq-item ")]') as $item){
            $heading=$xpath->query('./h2|./h3',$item)->item(0);$answers=[];
            foreach($xpath->query('./p',$item) as $answer){$answers[]=$text($answer->textContent);}
            if($heading && $answers){$questions[]=[$text($heading->textContent),implode(' ',$answers)];}
        }
        return $questions;
    }

    /** FAQPage built from questions that are visible on the page. */
    public static function faq(array $questions,string $canonical): array
    {
        $items=[];
        foreach($questions as [$question,$answer]){
            $question=trim((string) $question);$answer=trim((string) $answer);
            if($question!=='' && $answer!==''){$items[]=['@type'=>'Question','name'=>$question,'acceptedAnswer'=>['@type'=>'Answer','text'=>$answer]];}
        }
        return $items ? ['@context'=>'https://schema.org','@type'=>'FAQPage','@id'=>$canonical.'#faq','mainEntity'=>$items] : [];
    }
}
