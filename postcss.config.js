// postcss.config.js
module.exports = {
  plugins: {
    '@tailwindcss/postcss': {},
    // 'postcss-prefix-selector': {
    //   prefix: '#ra-root',
    //   transform(prefix, selector, prefixedSelector) {
    //     if (!selector.startsWith('.tw')) {
    //       return selector;
    //     }
    //     return prefixedSelector;
    //   }
    // }
  },
};
