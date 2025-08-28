module.exports = {
    // Don't extend @wordpress/stylelint-config - it's already loaded by @wordpress/scripts
    rules: {
      // Only add custom rules you specifically need
      'max-line-length': 120,
      'selector-class-pattern': null,
    },
    ignoreFiles: [
      'build/**/*.css',
      'node_modules/**/*.css',
      'vendor/**/*.css',
    ],
};