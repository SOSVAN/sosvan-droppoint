const mix = require("laravel-mix");
const BrowserSyncPlugin = require('browser-sync-webpack-plugin');
mix.ts("resources/js/app.ts", "public/js")
    .vue({ version: 3 })
    .sass('resources/sass/app.scss', 'public/css')
    .webpackConfig({
        plugins: [
            new BrowserSyncPlugin({
                host: 'localhost',
                port: 3000,
                proxy: 'http://127.0.0.1:8000', // replace with your local development URL
                files: [
                    'resources/views/**/*.blade.php',
                    'resources/js/**/*.vue',
                    'public/css/**/*.css',
                    'public/js/**/*.js'
                ]
            })
        ],
        module: {
            rules: [
                {
                    test: /\.tsx?$/,
                    loader: "ts-loader",
                    exclude: /node_modules/,
                    options: { appendTsSuffixTo: [/\.vue$/] },
                }
            ]
        },
        resolve: {
            extensions: ["*", ".js", ".jsx", ".vue", ".ts", ".tsx"],
        },
        experiments: {
            topLevelAwait: true
        },
    })
    .options({
        hmrOptions: {
            host: 'localhost',
            port: 8080
        },
        watchOptions: {
            usePolling: true,
            interval: 1000, // Poll every second
        }
    })
    .define({
        // Warning surpass for "You are running the esm-bundler build of vue-i18n ..."
        '__VUE_I18N_FULL_INSTALL__': JSON.stringify(true),
        '__VUE_I18N_LEGACY_API__': JSON.stringify(true),
        '__INTLIFY_PROD_DEVTOOLS__': JSON.stringify(true)
    });

if (mix.inProduction()) {
    mix.version();
}
