/**
 * Anilkumar Authorize.Net Payment Gateway Extension
 *
 * @category    Anilkumar
 * @package     Anilkumar_Authorizenet
 * @author      Anil Kumar
 */
define([
    'uiComponent',
    'Magento_Checkout/js/model/payment/renderer-list'
], function (Component, rendererList) {
    'use strict';

    rendererList.push({
        type: 'anilkumar_authorizenet',
        component: 'Anilkumar_Authorizenet/js/view/payment/method-renderer/anilkumar_authorizenet-method'
    });

    return Component.extend({});
});
