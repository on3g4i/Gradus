import 'popper.js';
import 'bootstrap';
import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';


/* import Chart from 'chart.js/auto';
window.Chart = Chart; */

import $ from 'jquery';
window.$ = window.jQuery = $;


import DataTable from 'datatables.net-dt';
