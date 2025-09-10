const esbuild = require('esbuild');
const { sassPlugin } = require('esbuild-sass-plugin');
const postcss = require('postcss');
const autoprefixer = require('autoprefixer');
const tailwindcss = require('tailwindcss');
const cssnano = require('cssnano');
const path = require('path');
const fs = require('fs-extra');

// Clean the build directory
async function clean() {
  await fs.emptyDir('public/assets');
  console.log('Cleaned build directory');
}

// Copy static assets
async function copyAssets() {
  await fs.copy('assets/fonts', 'public/assets/fonts');
  await fs.copy('assets/img', 'public/assets/img');
  console.log('Copied static assets');
}

// Build JavaScript and CSS
async function build() {
  try {
    // Build JavaScript
    await esbuild.build({
      entryPoints: ['assets/js/main.js'],
      bundle: true,
      minify: true,
      outfile: 'public/assets/js/main.min.js',
      sourcemap: process.env.NODE_ENV !== 'production',
      target: ['es2015'],
    });

    // Build CSS
    await esbuild.build({
      entryPoints: ['assets/css/style.css'],
      bundle: true,
      minify: true,
      outfile: 'public/assets/css/style.min.css',
      sourcemap: process.env.NODE_ENV !== 'production',
      plugins: [
        sassPlugin({
          async transform(source) {
            const { css } = await postcss([
              tailwindcss(),
              autoprefixer(),
              ...(process.env.NODE_ENV === 'production' ? [cssnano()] : []),
            ]).process(source, { from: undefined });
            return css;
          },
        }),
      ],
    });

    console.log('Build completed successfully!');
  } catch (error) {
    console.error('Build failed:', error);
    process.exit(1);
  }
}

// Watch for changes in development
async function watch() {
  const context = await esbuild.context({
    entryPoints: ['assets/js/main.js', 'assets/css/style.css'],
    bundle: true,
    outdir: 'public/assets',
    plugins: [
      sassPlugin({
        async transform(source) {
          const { css } = await postcss([
            tailwindcss(),
            autoprefixer(),
          ]).process(source, { from: undefined });
          return css;
        },
      }),
    ],
  });

  await context.watch();
  console.log('Watching for changes...');
}

// Run the appropriate command
async function run() {
  const command = process.argv[2];
  
  switch (command) {
    case 'dev':
      await clean();
      await copyAssets();
      await watch();
      break;
      
    case 'build':
    default:
      await clean();
      await copyAssets();
      await build();
      break;
  }
}

run();
