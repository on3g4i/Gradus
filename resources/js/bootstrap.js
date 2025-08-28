import $ from 'jquery';
window.$ = window.jQuery = $;
console.log($.fn.jquery);


import 'bootstrap';

import Swal from 'sweetalert2'
window.Swal = Swal;

import SignaturePad from 'signature_pad';
window.SignaturePad = SignaturePad;

import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

