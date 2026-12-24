const fs = require('fs');
const path = require('path');
const { ZipArchive } = require('archiver');

// What ships, relative to the repo root. Anything not listed stays out of the
// zip: developer docs, sources, tests, config and stray local files.
// assets/images/demo stays in because the Soli setup screen imports it.
const REQUIRED = [
    'style.css',
    'functions.php',
    'theme.json',
    'updater.php',
    'README.md',
    'LICENSE',
    'assets',
    'build/blocks-manifest.php',
    'build/blocks',
    'build/formats',
    'includes',
    'parts',
    'patterns',
    'content',
    'templates',
];
const OPTIONAL = [
    'screenshot.png',
    'styles',
    'languages',
];

// Never shipped, even inside a listed folder.
const IGNORE = ['**/.DS_Store', '**/*.map', '**/node_modules/**'];

fs.readdirSync(__dirname)
    .filter(file => path.extname(file) === '.zip')
    .forEach(file => {
        fs.unlinkSync(path.join(__dirname, file));
        console.log(`Deleted existing zip file: ${file}`);
    });

// Case matters on Linux CI runners: README.md, not readme.md.
const readmeContent = fs.readFileSync(path.join(__dirname, 'README.md'), 'utf8');
const nameMatch = readmeContent.match(/~Plugin Name:\s*(.+?)~/);
if (!nameMatch) {
    throw new Error('Could not find ~Plugin Name: ...~ in README.md');
}
const zipFileName = `${nameMatch[1].trim()}.zip`;

const missing = REQUIRED.filter(entry => !fs.existsSync(path.join(__dirname, entry)));
if (missing.length) {
    throw new Error(`Missing required package entries (did the build run?): ${missing.join(', ')}`);
}

const output = fs.createWriteStream(path.join(__dirname, zipFileName));
const archive = new ZipArchive({ zlib: { level: 9 } });

output.on('close', () => {
    console.log(`${zipFileName}: ${archive.pointer()} bytes`);
});
archive.on('error', err => {
    throw err;
});
archive.on('warning', err => {
    throw err;
});
archive.on('entry', entry => {
    console.log(`Archiving file: ${entry.name}`);
});

archive.pipe(output);

for (const entry of [...REQUIRED, ...OPTIONAL]) {
    const full = path.join(__dirname, entry);
    if (!fs.existsSync(full)) {
        continue;
    }
    if (fs.statSync(full).isDirectory()) {
        archive.glob('**/*', { cwd: full, ignore: IGNORE, nodir: true }, { prefix: entry });
    } else {
        archive.file(full, { name: entry });
    }
}

archive.finalize();
