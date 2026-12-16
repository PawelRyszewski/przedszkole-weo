const assets = new URL('./vendor/meal-pdf/', import.meta.url);
const fonts = [
  ['DejaVuSans.ttf', 'normal'],
  ['DejaVuSans-Bold.ttf', 'bold'],
];

function loadScript(filename) {
  return new Promise((resolve, reject) => {
    const script = document.createElement('script');
    script.src = new URL(filename, assets);
    script.onload = resolve;
    script.onerror = () => {
      script.remove();
      reject(new Error(`Nie udało się wczytać ${filename}.`));
    };
    document.head.append(script);
  });
}

async function loadFont(filename) {
  const response = await fetch(new URL(filename, assets));
  if (!response.ok) throw new Error(`Nie udało się wczytać fontu ${filename}.`);
  const blob = await response.blob();
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onload = () => resolve(reader.result.split(',')[1]);
    reader.onerror = () => reject(reader.error);
    reader.readAsDataURL(blob);
  });
}

async function loadPdfLibrary() {
  if (!window.jspdf?.jsPDF) await loadScript('jspdf.min.js');
  const { jsPDF } = window.jspdf;
  if (typeof jsPDF.API.autoTable !== 'function') await loadScript('autotable.min.js');
  return jsPDF;
}

function createPdf(menu, fontFiles, jsPDF) {
  const pdf = new jsPDF({orientation: menu.orientation ?? 'landscape', format: 'a4', putOnlyUsedFonts: true, compress: true});
  fonts.forEach(([filename, style], index) => {
    pdf.addFileToVFS(filename, fontFiles[index]);
    pdf.addFont(filename, 'DejaVu Sans', style);
  });

  const title = menu.title ?? 'Jadłospis';
  pdf.setProperties({title});
  pdf.setFont('DejaVu Sans', 'bold');
  pdf.setFontSize(20);
  const contentWidth = pdf.internal.pageSize.getWidth() - 24;
  const titleLines = pdf.splitTextToSize(title, contentWidth);
  pdf.text(titleLines, 12, 19);
  let startY = 25 + (titleLines.length - 1) * 9;
  if (menu.period) {
    pdf.setFontSize(11);
    const lines = pdf.splitTextToSize(menu.period, contentWidth);
    pdf.text(lines, 12, startY + 1);
    startY += 6 + (lines.length - 1) * 5;
  }

  const margin = {top: 12, right: 12, bottom: 12, left: 12};
  pdf.autoTable({
    head: [menu.head],
    body: menu.body,
    startY,
    margin,
    theme: 'grid',
    styles: {font: 'DejaVu Sans', fontSize: 10, cellPadding: 2.7, lineWidth: 0.15, lineColor: [192, 199, 186], textColor: [30, 40, 32]},
    headStyles: {fillColor: [232, 241, 220], textColor: [30, 40, 32]},
    columnStyles: {0: {cellWidth: 32, fontStyle: 'bold'}},
  });
  if (menu.allergens) {
    pdf.autoTable({
      head: [['Informacja o alergenach']],
      body: [[menu.allergens]],
      startY: pdf.lastAutoTable.finalY + 5,
      margin,
      theme: 'plain',
      showHead: 'everyPage',
      styles: {font: 'DejaVu Sans', fontSize: 9, cellPadding: 1.5},
    });
  }
  return pdf;
}

let pdfAssets;

document.querySelectorAll('[data-meal-export]').forEach(exportPanel => {
  const download = exportPanel.querySelector('[data-meal-download]');
  const status = exportPanel.querySelector('[data-meal-export-status]');

  exportPanel.querySelector('[data-meal-print]').addEventListener('click', () => window.print());
  download.addEventListener('click', async () => {
    download.disabled = true;
    status.textContent = 'Przygotowywanie PDF…';
    try {
      const menu = JSON.parse(exportPanel.querySelector('[data-meal-export-data]').textContent);
      pdfAssets ??= Promise.all([
        loadPdfLibrary(),
        Promise.all(fonts.map(([filename]) => loadFont(filename))),
      ]).catch(error => {
        pdfAssets = undefined;
        throw error;
      });
      const [jsPDF, fontFiles] = await pdfAssets;
      const pdf = createPdf(menu, fontFiles, jsPDF);
      const link = document.createElement('a');
      link.href = URL.createObjectURL(pdf.output('blob'));
      link.target = '_blank';
      link.rel = 'noopener noreferrer';
      link.download = menu.filename;
      link.click();
      setTimeout(() => URL.revokeObjectURL(link.href), 60000);
      status.textContent = 'PDF jest gotowy do pobrania.';
    } catch (error) {
      console.error('Nie udało się przygotować PDF.', error);
      status.textContent = 'Nie udało się pobrać PDF. Spróbuj ponownie lub wybierz Drukuj.';
    } finally {
      download.disabled = false;
    }
  });
  exportPanel.hidden = false;
});
