import $ from 'jquery';
window.$ = window.jQuery = $;
console.log($.fn.jquery);


import 'bootstrap';

import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

