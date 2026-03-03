var siteInit = function ($, NProgress, Toastr)  {
    $('form#shortenForm').on('beforeSubmit', function (e) {
        let $form = $(this);
        NProgress.start();

        $.ajax({
            url: $form.attr('action'),
            method: $form.attr('method'),
            data: $form.serialize(),

            success: function (data) {
                if (data.success && data.payload && data.payload.shortUrl) {
                    $('#originalUrlResult').val(data.payload.url);
                    $('#shortUrlResult').val(data.payload.shortUrl);
                    $('#qrCodeImage').attr('src', `/url/qr/${data.payload.shortHash}`)

                    $('.start-page-body').fadeOut(300, function () {
                        $('.result-page-body').fadeIn(300);
                    });

                    Toastr.success('Сокращение выполнено');
                }
            },

            error: function (xhr) {
                var errors = xhr.responseJSON.errors || {};
                $.each(errors, function(field, messages) {
                    if (Array.isArray(messages)) {
                        messages.forEach(function(msg) {
                            Toastr.error(msg);
                        });
                    } else {
                        Toastr.error(messages);
                    }
                });
            },

            complete: function () {
                NProgress.done();
            }
        });

        return false;
    });
};

$(document).ready(() => siteInit(jqInit(), nprogressInit(), toastrInit()));

var jqInit = () => $;

var nprogressInit = () =>
    window.nprogress.configure({
        showSpinner: true,
        speed: 300,
        trickleSpeed: 150,
        parent: '#nprogress-parent'
    });


var toastrInit = () => toastr;

function goBack() {
    $('.result-page-body').fadeOut(300, function () {
        $('#urlInput').val('');
        $('.start-page-body').fadeIn(300);
    });
}

function copyField(inputId, btn) {
    var input = document.getElementById(inputId);
    input.select();
    document.execCommand('copy');
    btn.querySelector('span').textContent = '✓';
    toastr.success('URL успешно скопирован!');
    setTimeout(function () { btn.querySelector('span').textContent = '⧉'; }, 2000);
}



