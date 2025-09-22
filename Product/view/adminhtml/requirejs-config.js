var config = {
  map: {
      '*': {
          'custom-email-validation': 'Echo_Product/js/custom-email-validation'
      }
  },
  shim: {
      'custom-email-validation': {
          deps: ['jquery', 'mage/validation']
      }
  }
};
