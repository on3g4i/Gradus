import 'print-this'
import SignaturePad from 'signature_pad';

const assinatura = document.querySelector('canvas');
const signaturePad = new SignaturePad(assinatura);
function isCanvasFilled(canvas) {
    const tempCanvas = document.createElement('canvas');
    tempCanvas.width = canvas.width;
    tempCanvas.height = canvas.height;
    const tempCtx = tempCanvas.getContext('2d');

    // Cria um canvas em branco para comparação
    tempCtx.fillStyle = 'white';
    tempCtx.fillRect(0, 0, tempCanvas.width, tempCanvas.height);

    // Compara os dados dos pixels
    return canvas.toDataURL() !== tempCanvas.toDataURL();
}
(function ($) {
    //O usuário cria o documento quando clica no botão
    $('#criarDocumento').on('click', function () {
        $('#documento').printThis({
            afterPrint: ()=>{
                window.location.href = '/documentos';
            }
        });
    });


    //Com dois cliques, a assinatura é limpa do canvas
    $('#assinatura').on('dblclick', () => {
        assinatura.getContext('2d').clearRect(0, 0, assinatura.width, assinatura.height);
    });

})(jQuery)