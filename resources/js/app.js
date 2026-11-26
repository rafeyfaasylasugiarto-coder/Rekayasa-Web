import $ from 'jquery';
window.$ = window.jQuery = $;

import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

import DataTable from 'datatables.net';
import 'datatables.net-bs5';

if (typeof $.fn.DataTable !== 'function' && typeof DataTable === 'function') {
    $.fn.DataTable = DataTable;
}

import toastr from 'toastr';
window.toastr = toastr;