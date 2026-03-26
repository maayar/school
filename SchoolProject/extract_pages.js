const fs = require('fs');

const filePath = 'C:/Users/BADR/.claude/projects/C--Users-BADR-Desktop-SchoolProject-shool-managment/78220e5e-ff50-49fe-9825-06a15cd7377d/tool-results/toolu_01FSNuLh3mKvrLG5By1oHuTZ.txt';

console.log('Reading Figma JSON...');
const raw = fs.readFileSync(filePath, 'utf-8');
const root = JSON.parse(raw);

console.log('');
console.log('Root: id="' + root.id + '", name="' + root.name + '", type="' + root.type + '"');
console.log('');
console.log('Direct children (' + root.children.length + ' total):');
console.log('');
console.log('---------------------------------------------------');
console.log('#'.padEnd(4) + 'ID'.padEnd(20) + 'TYPE'.padEnd(12) + 'NAME');
console.log('---------------------------------------------------');

root.children.forEach(function(child, i) {
  console.log(
    String(i + 1).padEnd(4) +
    String(child.id).padEnd(20) +
    String(child.type).padEnd(12) +
    child.name
  );
});

console.log('---------------------------------------------------');
