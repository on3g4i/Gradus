import 'print-this'
import SignaturePad from 'signature_pad';

const assinatura = document.querySelector('canvas');
const signaturePad = new SignaturePad(assinatura);

(function ($) {
    //O usuário cria o documento quando clica no botão
    $('#criarDocumento').on('click', function () {
        $('#documento').printThis({
            afterPrint: () => {
                //Pega a url e transforma em um array, cujo cada dado é uma parte dessa url
                const pathParts = window.location.pathname.split('/');
                const docId = pathParts[pathParts.length - 1];
                //Fácil de pegar a variável de id do tcc, maaaas, n tem mto oq fazer
                window.location.href = '/documentos/upload/' + docId;
            }
        });
    });


    //Com dois cliques, a assinatura é limpa do canvas
    $('#assinatura').on('dblclick', () => {
        assinatura.getContext('2d').clearRect(0, 0, assinatura.width, assinatura.height);
    });

})(jQuery)