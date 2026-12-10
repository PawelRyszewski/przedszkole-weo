<?php
class PogbudPdfArticle
{
    public static function render(array $article): string
    {
        $e=static fn($s)=>htmlspecialchars($s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
        $html='<div class="seo-article">'."\n".'<p class="pdf-subtitle">'.$e($article['subtitle']).'</p>'."\n";
        $blocks=$article['blocks'];$faq=false;
        for($i=0;$i<count($blocks);$i++){
            $block=$blocks[$i];
            if($block['kind']==='heading' && str_ends_with($block['text'],'?')){
                if(!$faq){$html.='<div class="pdf-faq">'."\n";$faq=true;}
                if(($blocks[$i+1]['kind']??'')!=='paragraph'){throw new RuntimeException('Brak odpowiedzi FAQ.');}
                $html.='<div class="pdf-faq-item"><h2>'.$e($block['text']).'</h2>'."\n".'<p>'.$e($blocks[++$i]['text']).'</p></div>'."\n";continue;
            }
            if($faq){$html.="</div>\n";$faq=false;}
            $tag=$block['kind']==='heading'?'h2':'p';$html.='<'.$tag.'>'.$e($block['text']).'</'.$tag.'>'."\n";
        }
        if($faq){$html.="</div>\n";}
        $html.='<div class="pdf-related"><h2>Linkowanie wewnętrzne</h2>'."\n";
        foreach($article['links'] as $link){$html.='<a href="'.$e($link['public_path']).'">'.$e($link['label']).'</a>'."\n";}
        return $html."</div>\n</div>";
    }
}
