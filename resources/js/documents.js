import 'print-this'
(function ($) {
    console.log('printThisCarregado')

    $('#formDocumento').on('submit', event => {
        event.preventDefault();
        $('#criarDocumento').on('click', function () {
            $('#documento').printThis();
            window.setTimeout(() => {
                event.target.submit();
            }, 1000)
        });
    });
})(jQuery)