require(
    [
        'Magento_Ui/js/lib/validation/validator',
        'jquery',
        'mage/translate'
], function(validator, $){

validator.addRule(
    'custom-name-validation',
    function (value) {
        // Check if the length is between 5 and 15 characters
        if (value.length < 5 || value.length > 15) {
            return false;
        }

        // Check if the first two characters are alphabets
        var firstTwoCharacters = value.substr(0, 2);
        if (!/^[a-zA-Z]+$/.test(firstTwoCharacters)) {
            return false;
        }

        // Additional validation logic (if any) can be added here

        return true; // If all conditions are met
    },
    $.mage.__('Name should be between 5 and 15 characters long, and the first two characters should be alphabets.')
);

});
