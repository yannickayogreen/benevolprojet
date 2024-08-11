const mix = require('laravel-mix');

mix.js('resources/js/app.js', 'public/js')
   .options({
       processCssUrls: false
   })
   .babelConfig({
       presets: ['@babel/preset-env'],
   })
   .sourceMaps();

mix.version();
