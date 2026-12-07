#!/usr/bin/env node

const fs = require('fs');
const path = require('path');

const svgDir = process.argv[2];
const outDir = process.argv[3];
if (!svgDir || !outDir) {
  console.error('Usage: node scripts/plantuml-svg-layout.cjs <svg-dir> <output-dir>');
  process.exit(1);
}

fs.mkdirSync(outDir, { recursive: true });

const files = fs.readdirSync(svgDir)
  .filter((name) => name.toLowerCase().endsWith('.svg'))
  .sort();

for (const file of files) {
  const content = fs.readFileSync(path.join(svgDir, file), 'utf8');
  const lines = [];
  const entities = new Map();

  const clusterPattern = /<g class="cluster"([^>]*)>([\s\S]*?)<\/g>/g;
  for (const match of content.matchAll(clusterPattern)) {
    const attrs = parseAttributes(match[1]);
    const inner = match[2];
    const rect = inner.match(/<rect\b([^>]*)\/>/);
    if (!rect) continue;
    const rectAttrs = parseAttributes(rect[1]);
    lines.push([
      'PACKAGE',
      decodeXml(attrs['data-qualified-name'] || ''),
      number(rectAttrs.x),
      number(rectAttrs.y),
      number(rectAttrs.width),
      number(rectAttrs.height),
    ].join('\t'));
  }

  const entityPattern = /<g class="entity"([^>]*)>([\s\S]*?)<\/g>/g;
  for (const match of content.matchAll(entityPattern)) {
    const attrs = parseAttributes(match[1]);
    const qualifiedName = decodeXml(attrs['data-qualified-name'] || '');
    if (!qualifiedName) continue;

    const inner = match[2];
    const ellipse = inner.match(/<ellipse\b([^>]*)\/>/);
    if (!ellipse) continue;
    const ellipseAttrs = parseAttributes(ellipse[1]);
    const cx = number(ellipseAttrs.cx);
    const cy = number(ellipseAttrs.cy);
    const rx = number(ellipseAttrs.rx);
    const ry = number(ellipseAttrs.ry);

    const isActorShape = /<path\b/.test(inner);
    if (!isActorShape) {
      const separator = qualifiedName.lastIndexOf('.');
      const alias = separator >= 0 ? qualifiedName.slice(separator + 1) : qualifiedName;
      const packageName = separator >= 0 ? qualifiedName.slice(0, separator) : '';
      entities.set(attrs.id, alias);
      lines.push([
        'USECASE',
        alias,
        packageName,
        trim(cx - rx),
        trim(cy - ry),
        trim(rx * 2),
        trim(ry * 2),
      ].join('\t'));
      continue;
    }

    const texts = [...inner.matchAll(/<text\b([^>]*)>([\s\S]*?)<\/text>/g)];
    let minTextX = cx;
    let maxTextX = cx;
    for (const text of texts) {
      const textAttrs = parseAttributes(text[1]);
      const x = number(textAttrs.x);
      const length = number(textAttrs.textLength);
      minTextX = Math.min(minTextX, x);
      maxTextX = Math.max(maxTextX, x + length);
    }
    const width = Math.max(100, Math.ceil(maxTextX - minTextX + 20));
    const alias = qualifiedName;
    entities.set(attrs.id, alias);
    lines.push([
      'ACTOR',
      alias,
      trim(cx - width / 2),
      trim(cy - 30),
      width,
      90,
    ].join('\t'));
  }

  const linkPattern = /<g class="link"([^>]*)>([\s\S]*?)<\/g>/g;
  for (const match of content.matchAll(linkPattern)) {
    const attrs = parseAttributes(match[1]);
    const from = entities.get(attrs['data-entity-1']);
    const to = entities.get(attrs['data-entity-2']);
    if (!from || !to) continue;

    const pathMatch = match[2].match(/<path\b([^>]*)\/>/);
    if (!pathMatch) continue;
    const pathAttrs = parseAttributes(pathMatch[1]);
    const points = samplePath(pathAttrs.d || '');
    if (points.length < 2) continue;

    const text = decodeXml(
      match[2].replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim()
    );
    const lower = text.toLowerCase();
    const kind = lower.includes('include')
      ? 'include'
      : (lower.includes('extend') ? 'extend' : 'dependency');
    const label = text
      .replace(/[«»]/g, '')
      .replace(/^include$/i, '')
      .replace(/^extend$/i, '')
      .trim();

    lines.push([
      'LINK',
      from,
      to,
      kind,
      label.replace(/\t/g, ' ').replace(/\r?\n/g, ' '),
      points.map((point) => `${trim(point.x)},${trim(point.y)}`).join(';'),
    ].join('\t'));
  }

  const outputName = path.basename(file, '.svg') + '.layout.tsv';
  fs.writeFileSync(path.join(outDir, outputName), lines.join('\n') + '\n', 'utf8');
  console.log(`${outputName}: packages/usecases/actors/links ${lines.length}`);
}

function parseAttributes(source) {
  const attrs = {};
  const pattern = /([A-Za-z_:][-A-Za-z0-9_:.]*)="([^"]*)"/g;
  for (const match of source.matchAll(pattern)) {
    attrs[match[1]] = match[2];
  }
  return attrs;
}

function samplePath(d) {
  const tokens = d.match(/[A-Za-z]|-?(?:\d+\.?\d*|\.\d+)/g) || [];
  const points = [];
  let i = 0;
  let command = '';
  let current = { x: 0, y: 0 };

  while (i < tokens.length) {
    if (/^[A-Za-z]$/.test(tokens[i])) {
      command = tokens[i++];
      if (command === 'Z' || command === 'z') continue;
    }

    if (command === 'M' || command === 'L') {
      const x = Number(tokens[i++]);
      const y = Number(tokens[i++]);
      current = { x, y };
      points.push(current);
      if (command === 'M') command = 'L';
      continue;
    }

    if (command === 'C') {
      const x1 = Number(tokens[i++]);
      const y1 = Number(tokens[i++]);
      const x2 = Number(tokens[i++]);
      const y2 = Number(tokens[i++]);
      const x = Number(tokens[i++]);
      const y = Number(tokens[i++]);
      for (let step = 1; step <= 6; step++) {
        const t = step / 6;
        const mt = 1 - t;
        points.push({
          x: mt * mt * mt * current.x
            + 3 * mt * mt * t * x1
            + 3 * mt * t * t * x2
            + t * t * t * x,
          y: mt * mt * mt * current.y
            + 3 * mt * mt * t * y1
            + 3 * mt * t * t * y2
            + t * t * t * y,
        });
      }
      current = { x, y };
      continue;
    }

    i++;
  }

  return points;
}

function number(value) {
  return Number(value || 0);
}

function trim(value) {
  return Math.round(value * 10) / 10;
}

function decodeXml(value) {
  return String(value)
    .replace(/&quot;/g, '"')
    .replace(/&apos;/g, "'")
    .replace(/&lt;/g, '<')
    .replace(/&gt;/g, '>')
    .replace(/&amp;/g, '&');
}
