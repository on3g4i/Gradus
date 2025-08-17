import $ from 'jquery';
window.$ = window.jQuery = $;


console.log('jQuery version:', $.fn.jquery);

import 'bootstrap';

import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';



