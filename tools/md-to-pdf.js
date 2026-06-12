/**
 * Conversion Markdown → PDF avec rendu Mermaid
 * Utilise puppeteer-core + Microsoft Edge (déjà installé sur le poste).
 */
const fs = require('fs');
const path = require('path');
const puppeteer = require('puppeteer-core');
const { marked } = require('marked');

// Détection du navigateur disponible
const BROWSERS = [
    'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
    'C:\\Program Files\\Microsoft\\Edge\\Application\\msedge.exe',
    'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
    'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
];
const browserPath = BROWSERS.find(p => fs.existsSync(p));
if (!browserPath) {
    console.error('Aucun navigateur Edge ou Chrome trouvé.');
    process.exit(1);
}
console.log('Navigateur utilisé :', browserPath);

// Configuration de marked : on garde les blocs ```mermaid``` à part
const renderer = new marked.Renderer();
const originalCode = renderer.code.bind(renderer);
renderer.code = function (code, infostring) {
    // marked v12 passe parfois un objet { text, lang } selon la version
    const text = typeof code === 'object' ? code.text : code;
    const lang = typeof code === 'object' ? code.lang : infostring;
    if (lang === 'mermaid') {
        return `<div class="mermaid">${text}</div>`;
    }
    return originalCode(code, infostring);
};
marked.setOptions({ renderer, gfm: true, breaks: false });

function buildHtml(markdown, title) {
    // Pré-traitement : extraire les blocs mermaid avant que marked ne les échappe
    const mermaidBlocks = [];
    const processedMd = markdown.replace(/```mermaid\s*\n([\s\S]*?)```/g, (_, content) => {
        const id = mermaidBlocks.length;
        mermaidBlocks.push(content.trim());
        return `<!--MERMAID_${id}-->`;
    });

    let htmlBody = marked.parse(processedMd);
    // Réinjecter les diagrammes mermaid
    htmlBody = htmlBody.replace(/<!--MERMAID_(\d+)-->/g, (_, id) => {
        return `<div class="mermaid">${mermaidBlocks[Number(id)]}</div>`;
    });

    return `<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>${title}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/mermaid@10.9.0/dist/mermaid.min.js"></script>
<style>
  :root {
    --ink: #1a1410;
    --brick: #8b4513;
    --gold: #c9a961;
    --gold-pale: #f4ebd0;
    --cream-soft: #faf5ec;
    --line: #e8dfd0;
    --text: #2a2018;
    --text-muted: #8a7f72;
  }
  @page { size: A4; margin: 18mm 16mm 22mm 16mm; }
  * { box-sizing: border-box; }
  body {
    font-family: 'Inter', -apple-system, sans-serif;
    color: var(--text);
    line-height: 1.6;
    font-size: 10.5pt;
    margin: 0;
    padding: 0 4px;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }
  h1, h2, h3, h4, h5, h6 {
    font-family: 'Playfair Display', Georgia, serif;
    color: var(--ink);
    page-break-after: avoid;
    line-height: 1.25;
    letter-spacing: -0.01em;
    margin-top: 1.4em;
    margin-bottom: 0.6em;
    font-weight: 600;
  }
  h1 {
    font-size: 2rem;
    color: var(--brick);
    border-bottom: 2px solid var(--gold);
    padding-bottom: 10px;
    margin-top: 0.5em;
  }
  h2 {
    font-size: 1.55rem;
    color: var(--brick);
    border-left: 4px solid var(--gold);
    padding-left: 14px;
  }
  h3 { font-size: 1.25rem; color: var(--ink); }
  h4 { font-size: 1.08rem; color: var(--ink); }
  p { margin: 0.6em 0; text-align: justify; }
  a { color: var(--brick); text-decoration: none; }
  strong { color: var(--ink); font-weight: 600; }
  em { color: var(--text); }
  code {
    background: var(--cream-soft);
    color: var(--brick);
    padding: 2px 6px;
    border-radius: 4px;
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.86em;
    border: 1px solid var(--line);
  }
  pre {
    background: var(--ink);
    color: #f5ede0;
    padding: 14px 18px;
    border-radius: 8px;
    overflow-x: auto;
    font-size: 0.82rem;
    line-height: 1.5;
    page-break-inside: avoid;
    border-left: 4px solid var(--gold);
  }
  pre code {
    background: transparent;
    color: inherit;
    padding: 0;
    border: none;
    font-size: inherit;
  }
  blockquote {
    border-left: 4px solid var(--gold);
    background: var(--cream-soft);
    padding: 12px 18px;
    margin: 1em 0;
    color: var(--text);
    border-radius: 0 6px 6px 0;
    font-style: italic;
  }
  ul, ol { padding-left: 22px; margin: 0.6em 0; }
  li { margin: 0.25em 0; }
  hr {
    border: 0;
    border-top: 1px solid var(--line);
    margin: 28px 0;
  }
  table {
    border-collapse: collapse;
    width: 100%;
    margin: 1em 0;
    font-size: 0.86rem;
    page-break-inside: avoid;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
  }
  th, td {
    border: 1px solid var(--line);
    padding: 8px 12px;
    text-align: left;
    vertical-align: top;
  }
  th {
    background: var(--gold-pale);
    color: var(--ink);
    font-weight: 600;
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    border-bottom: 2px solid var(--gold);
  }
  tr:nth-child(even) td { background: #fcfaf4; }
  .mermaid {
    text-align: center;
    margin: 24px 0;
    padding: 16px;
    background: #fbf8f0;
    border: 1px solid var(--line);
    border-radius: 8px;
    page-break-inside: avoid;
  }
  .mermaid svg { max-width: 100%; height: auto; }
  /* Saut de page Markdown via <div style="page-break-after: always"> */
  div[style*="page-break"] { display: block; height: 0; }
  /* Premier h1 = page de garde */
  h1:first-of-type {
    text-align: center;
    font-size: 2.4rem;
    margin-top: 80px;
    margin-bottom: 30px;
    border-bottom: none;
  }
  @media print {
    h1, h2, h3 { page-break-after: avoid; }
    table, .mermaid, pre, blockquote { page-break-inside: avoid; }
    img { max-width: 100%; }
  }
</style>
</head>
<body>
${htmlBody}
<script>
  mermaid.initialize({
    startOnLoad: false,
    theme: 'base',
    themeVariables: {
      primaryColor: '#f4ebd0',
      primaryTextColor: '#1a1410',
      primaryBorderColor: '#c9a961',
      lineColor: '#8b4513',
      secondaryColor: '#faf5ec',
      tertiaryColor: '#ffffff',
      fontFamily: 'Inter, sans-serif',
      fontSize: '13px'
    },
    flowchart: { curve: 'basis', useMaxWidth: true, htmlLabels: true },
    sequence: { useMaxWidth: true, mirrorActors: false, actorMargin: 50 },
    er: { useMaxWidth: true },
    stateDiagram: { useMaxWidth: true }
  });
  window.__mermaidDone = false;
  (async () => {
    try {
      await mermaid.run({ querySelector: '.mermaid' });
    } catch (e) {
      console.error('Erreur Mermaid:', e);
    }
    window.__mermaidDone = true;
  })();
</script>
</body>
</html>`;
}

async function convert(inputMd, outputPdf, title) {
    console.log('\n▶ Conversion :', inputMd);
    const markdown = fs.readFileSync(inputMd, 'utf-8');
    const html = buildHtml(markdown, title);

    const tmpHtml = path.resolve(outputPdf.replace(/\.pdf$/i, '.tmp.html'));
    fs.writeFileSync(tmpHtml, html, 'utf-8');

    const browser = await puppeteer.launch({
        executablePath: browserPath,
        headless: 'new',
        args: ['--no-sandbox', '--disable-setuid-sandbox', '--font-render-hinting=none'],
    });
    try {
        const page = await browser.newPage();
        await page.emulateMediaType('print');
        const fileUrl = 'file:///' + tmpHtml.replace(/\\/g, '/');
        await page.goto(fileUrl, { waitUntil: 'domcontentloaded', timeout: 120000 });
        // Attendre que les polices et scripts se chargent
        await page.waitForFunction(() => document.fonts && document.fonts.status === 'loaded', { timeout: 60000 }).catch(() => {});

        // Attendre que Mermaid finisse de rendre tous les diagrammes
        await page.waitForFunction(() => window.__mermaidDone === true, { timeout: 120000 });
        // Petit délai pour s'assurer du rendu des polices
        await new Promise(r => setTimeout(r, 800));

        await page.pdf({
            path: outputPdf,
            format: 'A4',
            margin: { top: '18mm', right: '16mm', bottom: '22mm', left: '16mm' },
            printBackground: true,
            displayHeaderFooter: true,
            headerTemplate: `<div style="font-size:8pt; color:#8a7f72; width:100%; text-align:right; padding:0 16mm; font-family:Inter,sans-serif;">Le Gourmet — ${title}</div>`,
            footerTemplate: `<div style="font-size:8pt; color:#8a7f72; width:100%; text-align:center; font-family:Inter,sans-serif;">Page <span class="pageNumber"></span> / <span class="totalPages"></span></div>`,
        });
        console.log('  ✓ PDF généré :', outputPdf);
    } finally {
        await browser.close();
        try { fs.unlinkSync(tmpHtml); } catch (e) {}
    }
}

(async () => {
    const root = path.resolve(__dirname, '..');
    const only = process.argv[2];
    try {
        if (!only || only === 'rapport') {
            await convert(
                path.join(root, 'RAPPORT.md'),
                path.join(root, 'RAPPORT.pdf'),
                'Rapport de projet'
            );
        }
        if (!only || only === 'code') {
            await convert(
                path.join(root, 'EXPLICATION_CODE.md'),
                path.join(root, 'EXPLICATION_CODE.pdf'),
                'Explication du code'
            );
        }
        console.log('\n✔ Tous les PDF ont été générés avec succès.');
    } catch (err) {
        console.error('\n✗ Erreur :', err.message);
        process.exit(1);
    }
})();
