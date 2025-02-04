const defaultConfig = require('@wordpress/scripts/config/webpack.config');

module.exports = {
    ...defaultConfig, // Extend WordPress's default Webpack config
    module: {
        ...defaultConfig.module, // Include all default rules
        rules: [
            ...defaultConfig.module.rules, // Keep default rules
            {
                test: /\.js$/, // Apply this rule to .js files
                exclude: /node_modules/, // Skip processing files in node_modules
                use: {
                    loader: 'babel-loader', // Use Babel loader for transpiling
                    options: {
                        presets: [
                            '@wordpress/babel-preset-default', // Default WordPress transformations
                            '@babel/preset-react' // JSX support
                        ],
                    },
                },
            },
        ],
    },
};
