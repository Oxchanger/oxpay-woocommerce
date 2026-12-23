(function () {
    'use strict';

    if (
        typeof window === 'undefined' ||
        !window.wc ||
        !window.wc.wcBlocksRegistry ||
        !window.wc.wcSettings ||
        !window.wp ||
        !window.wp.element ||
        !window.wp.htmlEntities
    ) {
        return;
    }

    var registerPaymentMethod = window.wc.wcBlocksRegistry.registerPaymentMethod;
    var getSetting = window.wc.wcSettings.getSetting;
    var createElement = window.wp.element.createElement;
    var decodeEntities = window.wp.htmlEntities.decodeEntities;

    var settings = getSetting('oxpay_crypto_data', {});
    var defaultTitle = 'Pay with Crypto (USDT, TON, BTC, SOL)';
    var defaultDescription =
        'Pay securely with USDT (TRC-20, TON, BEP-20, Polygon, Arbitrum, Base, ERC-20), USDC, TON, SOL, or Bitcoin.';

    var labelText = decodeEntities(settings.title || defaultTitle);
    var descriptionText = decodeEntities(settings.description || defaultDescription);

    var Content = function () {
        return createElement('div', { className: 'oxpay-wc-blocks-description' }, descriptionText);
    };

    var Label = function (props) {
        var PaymentMethodLabel = props.components && props.components.PaymentMethodLabel;
        if (PaymentMethodLabel) {
            return createElement(PaymentMethodLabel, { text: labelText });
        }
        return createElement('span', null, labelText);
    };

    registerPaymentMethod({
        name: 'oxpay_crypto',
        label: createElement(Label, null),
        content: createElement(Content, null),
        edit: createElement(Content, null),
        canMakePayment: function () {
            return true;
        },
        ariaLabel: labelText,
        supports: {
            features: Array.isArray(settings.supports) ? settings.supports : ['products']
        }
    });
})();
