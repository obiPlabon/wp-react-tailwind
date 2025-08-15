const defaultConfig = require('@wordpress/scripts/config/webpack.config');
const path = require('path');

module.exports = {
  ...defaultConfig,
  watchOptions: {
    ...defaultConfig.watchOptions,
    ignored: ['**/build'],
  },
  resolve: {
    ...defaultConfig.resolve,
    alias: {
      ...defaultConfig.resolve?.alias,
      '@': path.resolve(process.cwd(), 'src'),
    },
  },
};
