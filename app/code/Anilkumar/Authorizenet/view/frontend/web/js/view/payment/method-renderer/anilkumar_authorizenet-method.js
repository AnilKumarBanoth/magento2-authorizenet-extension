/**
 * Anilkumar Authorize.Net Payment Gateway Extension
 *
 * @category    Anilkumar
 * @package     Anilkumar_Authorizenet
 * @author      Anil Kumar
 */
define([
    'Magento_Payment/js/view/payment/cc-form',
    'jquery',
    'Magento_Payment/js/model/credit-card-validation/validator',
    'Magento_Checkout/js/action/place-order',
    'Magento_Checkout/js/model/full-screen-loader',
    'Magento_Ui/js/model/messageList'
], function (Component, $, validator, placeOrderAction, fullScreenLoader, messageList) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Anilkumar_Authorizenet/payment/anilkumar_authorizenet',
            code: 'anilkumar_authorizenet'
        },

        /**
         * Initialize component
         */
        initialize: function () {
            this._super();
            return this;
        },

        /**
         * Get payment method code
         *
         * @returns {String}
         */
        getCode: function () {
            return this.code;
        },

        /**
         * Check if payment method is active
         *
         * @returns {Boolean}
         */
        isActive: function () {
            var config = window.checkoutConfig.payment[this.getCode()];
            return config ? config.isActive : false;
        },

        /**
         * Get payment method title
         *
         * @returns {String}
         */
        getTitle: function () {
            var config = window.checkoutConfig.payment[this.getCode()];
            return config && config.title ? config.title : 'Credit Card (Authorize.Net)';
        },

        /**
         * Check if in sandbox mode
         *
         * @returns {Boolean}
         */
        isSandbox: function () {
            var config = window.checkoutConfig.payment[this.getCode()];
            return config ? config.isSandbox : true;
        },

        /**
         * Get payment additional data
         *
         * @returns {Object}
         */
        getData: function () {
            return {
                'method': this.item.method,
                'additional_data': {
                    'cc_cid': this.creditCardVerificationNumber(),
                    'cc_type': this.creditCardType(),
                    'cc_exp_year': this.creditCardExpYear(),
                    'cc_exp_month': this.creditCardExpMonth(),
                    'cc_number': this.creditCardNumber()
                }
            };
        },

        /**
         * Validate credit card form
         *
         * @returns {Boolean}
         */
        validate: function () {
            var form = $('#' + this.getCode() + '-form');
            return form.validation() && form.validation('isValid');
        }
    });
});
