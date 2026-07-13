/* global customer_journey */
'use strict';

var CustomerJourney = window.CustomerJourney || (function(document, window) {
  var app = {
    init: function() {
      var timeStamp = Math.round(Date.now() / 1000);
      var cookie = app.getCookie('_cjforwoo');
      var data = {};
      var url = window.location.href;
      var maxSteps = (typeof customer_journey !== 'undefined' && customer_journey.max_steps) ? Number(customer_journey.max_steps) : 60;
      var cookieDays = (typeof customer_journey !== 'undefined' && customer_journey.cookie_lifetime) ? Number(customer_journey.cookie_lifetime) : 7;

      if (!cookie && document.referrer !== '' && !document.referrer.startsWith(window.location.origin)) {
        data[timeStamp - 2] = document.referrer + '|#|{ReferrerPageTitle}';
      }

      url += '|#|' + document.title;

      if (typeof customer_journey !== 'undefined' && customer_journey.page_id) {
        url += '|#|' + Number(customer_journey.page_id);
      }

      if (cookie) {
        try {
          data = JSON.parse(cookie) || {};
        } catch (e) {
          data = {};
        }
      }

      var lastKey = Object.keys(data).sort().pop();
      if (lastKey && decodeURIComponent(String(data[lastKey]).split('|#|')[0]) === window.location.href) {
        return;
      }

      data[timeStamp] = encodeURIComponent(url);

      var keys = Object.keys(data).sort(function(a, b) {
        return Number(a) - Number(b);
      });

      while (keys.length > maxSteps) {
        delete data[keys.shift()];
      }

      app.createCookie('_cjforwoo', JSON.stringify(data), cookieDays);
    },

    createCookie: function(name, value, days) {
      var secure = '';
      if (typeof customer_journey !== 'undefined' && customer_journey.is_ssl) {
        secure = ';secure';
      }

      var date = new Date();
      date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
      var expires = ';expires=' + date.toUTCString();
      document.cookie = name + '=' + value + expires + ';path=/;samesite=lax' + secure;
    },

    getCookie: function(name) {
      var nameEQ = name + '=';
      var ca = document.cookie.split(';');
      for (var i = 0; i < ca.length; i++) {
        var c = ca[i];
        while (' ' === c.charAt(0)) {
          c = c.substring(1, c.length);
        }
        if (0 === c.indexOf(nameEQ)) {
          return c.substring(nameEQ.length, c.length);
        }
      }
      return null;
    }
  };

  return app;
}(document, window));

CustomerJourney.init();
