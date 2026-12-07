#!/usr/bin/env node

const fs = require('fs');
const path = require('path');

const sourceDir = process.argv[2];
const outputFile = process.argv[3] || 'Binusian-Market-Use-Cases.xmi';
const modelName = process.argv[4] || 'Binusian Market Use Cases';

if (!sourceDir) {
  console.error('Usage: node scripts/plantuml-to-visual-paradigm-xmi.js <source-dir> <output-xmi> [model-name]');
  process.exit(1);
}

const packagePattern = /^package\s+"([^"]+)"\s*\{/;
const actorPattern = /^actor\s+"((?:\\.|[^"])*)"\s+as\s+([A-Za-z0-9_]+)/;
const useCasePattern = /^usecase\s+([A-Za-z0-9_]+)\s+as\s+"((?:\\.|[^"])*)"(?:\s+<<([^>]+)>>)?/;
const relationPattern = /^([A-Za-z0-9_]+)\s*(\.\.>|<\.\.|-->)\s*([A-Za-z0-9_]+)(?:\s*:\s*(.*))?$/;
const titlePattern = /^title\s+(.+)$/;

const files = fs.readdirSync(sourceDir)
  .filter((name) => name.toLowerCase().endsWith('.puml'))
  .sort();

if (files.length === 0) {
  console.error(`No .puml files found in ${sourceDir}`);
  process.exit(1);
}

const diagrams = files.map((file) => parseDiagram(path.join(sourceDir, file), file));
const xml = buildXmi(diagrams);
fs.writeFileSync(outputFile, xml, 'utf8');

const counts = diagrams.reduce((result, diagram) => {
  result.actors += diagram.actors.size;
  result.useCases += diagram.useCases.size;
  result.relations += diagram.relations.length;
  return result;
}, { actors: 0, useCases: 0, relations: 0 });

console.log(`Created ${path.resolve(outputFile)}`);
console.log(`Diagrams: ${diagrams.length}, actors: ${counts.actors}, use cases: ${counts.useCases}, relations: ${counts.relations}`);

function parseDiagram(file, filename) {
  const lines = fs.readFileSync(file, 'utf8').split(/\r?\n/);
  const id = path.basename(filename, path.extname(filename)).replace(/[^A-Za-z0-9_]/g, '_');
  const diagram = {
    id,
    title: path.basename(filename, path.extname(filename)),
    packages: new Map(),
    actors: new Map(),
    useCases: new Map(),
    relations: [],
  };

  let currentPackage = null;

  for (const rawLine of lines) {
    const line = rawLine.trim();
    if (
      line === '' || line.startsWith("'") || line.startsWith('@') ||
      line.startsWith('skinparam') || line.startsWith('left ') ||
      line.startsWith('note ') || line === 'end note' ||
      line.startsWith('legend') || line === 'endlegend'
    ) {
      continue;
    }

    let match = line.match(titlePattern);
    if (match) {
      diagram.title = unescape(match[1].trim());
      continue;
    }

    match = line.match(packagePattern);
    if (match) {
      currentPackage = unescape(match[1]);
      diagram.packages.set(currentPackage, { name: currentPackage });
      continue;
    }

    if (line === '}') {
      currentPackage = null;
      continue;
    }

    match = line.match(actorPattern);
    if (match) {
      diagram.actors.set(match[2], {
        alias: match[2],
        name: unescape(match[1]),
      });
      continue;
    }

    match = line.match(useCasePattern);
    if (match) {
      if (!currentPackage) {
        currentPackage = 'Use Cases';
        diagram.packages.set(currentPackage, { name: currentPackage });
      }
      diagram.useCases.set(match[1], {
        alias: match[1],
        name: unescape(match[2]),
        stereotype: match[3] ? match[3].trim() : null,
        packageName: currentPackage,
      });
      continue;
    }

    match = line.match(relationPattern);
    if (match) {
      const reversed = match[2] === '<..';
      diagram.relations.push({
        from: reversed ? match[3] : match[1],
        to: reversed ? match[1] : match[3],
        label: (match[4] || '').trim(),
      });
    }
  }

  return diagram;
}

function buildXmi(diagrams) {
  const lines = [
    '<?xml version="1.0" encoding="UTF-8"?>',
    '<xmi:XMI xmi:version="2.1"',
    '    xmlns:xmi="http://schema.omg.org/spec/XMI/2.1"',
    '    xmlns:uml="http://schema.omg.org/spec/UML/2.0">',
    `  <uml:Model xmi:id="model_binusian_market" name="${escapeXml(modelName)}">`,
  ];

  for (const diagram of diagrams) {
    const rootId = `${diagram.id}_root`;
    lines.push(
      `    <ownedMember xmi:type="uml:Package" xmi:id="${rootId}" name="${escapeXml(diagram.title)}" visibility="public">`,
    );

    for (const [packageName, pack] of diagram.packages) {
      const packageId = packageIdFor(diagram, packageName);
      lines.push(
        `      <ownedMember xmi:type="uml:Package" xmi:id="${packageId}" name="${escapeXml(pack.name)}" visibility="public">`,
      );

      for (const useCase of diagram.useCases.values()) {
        if (useCase.packageName !== packageName) continue;
        const useCaseId = modelIdFor(diagram, useCase.alias);
        lines.push(
          `        <ownedMember xmi:type="uml:UseCase" xmi:id="${useCaseId}" name="${escapeXml(useCase.name)}" visibility="public">`,
          '          <xmi:Extension extender="Visual Paradigm">',
          '            <isRoot xmi:value="false"/>',
          '            <ucRank value="0"/>',
          '            <businessModel xmi:value="false"/>',
          '            <qualityScore value="-1"/>',
          '          </xmi:Extension>',
        );

        diagram.relations.forEach((relation, index) => {
          if (relation.from !== useCase.alias || !diagram.useCases.has(relation.to)) return;
          const lowerLabel = relation.label.toLowerCase();
          const relationId = `${diagram.id}_uc_rel_${String(index + 1).padStart(3, '0')}`;
          const targetId = modelIdFor(diagram, relation.to);
          if (lowerLabel.includes('include')) {
            lines.push(
              `          <include xmi:type="uml:Include" xmi:id="${relationId}" addition="${targetId}">`,
              '            <xmi:Extension extender="Visual Paradigm">',
              '              <qualityScore value="-1"/>',
              '            </xmi:Extension>',
              '          </include>',
            );
          } else if (lowerLabel.includes('extend')) {
            lines.push(
              `          <extend xmi:type="uml:Extend" xmi:id="${relationId}" extendedCase="${targetId}">`,
              '            <xmi:Extension extender="Visual Paradigm">',
              '              <qualityScore value="-1"/>',
              '            </xmi:Extension>',
              '          </extend>',
            );
          }
        });

        lines.push('        </ownedMember>');
      }

      lines.push('      </ownedMember>');
    }

    for (const actor of diagram.actors.values()) {
      const actorId = modelIdFor(diagram, actor.alias);
      lines.push(
        `      <ownedMember xmi:type="uml:Actor" xmi:id="${actorId}" name="${escapeXml(actor.name)}" visibility="public">`,
        '        <xmi:Extension extender="Visual Paradigm">',
        '          <isRoot xmi:value="false"/>',
        '          <businessModel xmi:value="false"/>',
        '          <qualityScore value="-1"/>',
        '        </xmi:Extension>',
        '      </ownedMember>',
      );
    }

    let relationshipIndex = 0;
    for (const relation of diagram.relations) {
      const fromIsActor = diagram.actors.has(relation.from);
      const toIsActor = diagram.actors.has(relation.to);
      const fromIsUseCase = diagram.useCases.has(relation.from);
      const toIsUseCase = diagram.useCases.has(relation.to);
      if (!(fromIsActor && toIsUseCase) && !(fromIsUseCase && toIsActor) && !(fromIsUseCase && toIsUseCase)) {
        continue;
      }

      relationshipIndex += 1;
      const relationId = `${diagram.id}_rel_${String(relationshipIndex).padStart(3, '0')}`;
      const fromId = modelIdFor(diagram, relation.from);
      const toId = modelIdFor(diagram, relation.to);
      const lowerLabel = relation.label.toLowerCase();

      if ((fromIsActor && toIsUseCase) || (fromIsUseCase && toIsActor)) {
        lines.push(
          `      <ownedMember xmi:type="uml:Association" xmi:id="${relationId}" name="" isDerived="false">`,
          `        <memberEnd xmi:idref="${relationId}_from"/>`,
          `        <ownedEnd xmi:type="uml:Property" xmi:id="${relationId}_from" type="${fromId}" association="${relationId}" visibility="public"/>`,
          `        <memberEnd xmi:idref="${relationId}_to"/>`,
          `        <ownedEnd xmi:type="uml:Property" xmi:id="${relationId}_to" type="${toId}" association="${relationId}" visibility="public"/>`,
          '      </ownedMember>',
        );
      } else if (!lowerLabel.includes('include') && !lowerLabel.includes('extend')) {
        lines.push(
          `      <ownedMember xmi:type="uml:Dependency" xmi:id="${relationId}" client="${fromId}" supplier="${toId}" name="${escapeXml(relation.label)}" visibility="public"/>`,
        );
      }
    }

    lines.push('    </ownedMember>');
  }

  lines.push('  </uml:Model>', '</xmi:XMI>', '');
  return lines.join('\n');
}

function modelIdFor(diagram, alias) {
  return `${diagram.id}_${alias}`;
}

function packageIdFor(diagram, packageName) {
  return `${diagram.id}_pkg_${Buffer.from(packageName).toString('hex').slice(0, 24)}`;
}

function unescape(value) {
  return value.replace(/\\n/g, ' ').replace(/\\"/g, '"');
}

function escapeXml(value) {
  return String(value)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&apos;');
}
