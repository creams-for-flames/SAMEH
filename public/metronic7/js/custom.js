var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
moment.locale('ar');
var DatatableTranslation = {
    records: {
        processing: 'الرجاء الإنتظار...',
        noRecords: 'لا يوجد نتائج',
    },
    toolbar: {
        pagination: {
            items: {
                default: {
                    first: 'الأولى',
                    prev: 'السابق',
                    next: 'التالي',
                    last: 'الأخيرة',
                    more: 'المزيد من الصفحات',
                    input: 'رقم الصفحة',
                    select: 'عدد الصفوف في الصفحة'
                },
                info: 'عرض {{start}} - {{end}} من {{total}} عناصر'
            }
        }
    }
}
$(document).on('submit', 'form.needs-validation', function (event) {
    var form = this;
    if (form.checkValidity() === false) {
        event.preventDefault();
        event.stopPropagation();
    }
    form.classList.add('was-validated');
});

function dd($v) {
    console.log($v);
}

if ($('.kt-selectpicker').length > 0) {
    $('.kt-selectpicker').selectpicker();
}

if ($('.kt-select2').length > 0) {
    $('.kt-select2').select2({});
}

function submit_form($form, $data, $button) {
    KTApp.block("body")
    $.ajax({
        type: "POST",
        url: $form.attr('action'),
        data: $data,
        success: function ($response) {
            if ($form.attr('data-after-submit')) {
                window[$form.attr('data-after-submit')]($form, $response);
            }
            if ($response.redirect_url) {
                window.location.href = $response.redirect_url;
            } else if ($form.attr('data-notify') == 'true') {
                if ($form.attr('data-reset') == 'true') {
                    $form[0].reset();
                }
                if ($response.status) {
                    notify('success', $response.message);
                } else {
                    notify('error', $response.message);
                }
            }

            if ($response.status && $form.attr('data-reset') == 'true') {
                $form.find('input,textarea').val('');
            }
        },
        complete: function (XHR) {
            KTApp.unblock("body")
        },
        error: function ($response) {
            KTApp.unblock("body")
            if (typeof grecaptcha != 'undefined') {
                grecaptcha.execute('6Lf8xOYUAAAAAO-tmCNh14j-Qk3_xR9wGsAAvbcL', {
                    action: 'register'
                }).then(function (token) {
                    document.querySelector('#_recaptcha').value = token;
                });
            }
            $errors = JSON.parse($response.responseText).errors;
            $.each($errors, function (key, value) {
                $form.find('input[name="' + key + '"]').addClass('error');
                notify('error', value);
            });

        },
        dataType: 'JSON'
    });
}

function notify(status, message) {
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": false,
        "progressBar": false,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };
    toastr[status](message)
}

$(document).on('click', '.datatable .datatable-row .delete', function () {
    var $this = $(this);

    Swal.fire({
        title: "هل أنت متأكد؟",
        text: "لا تستطيع استرجاع العناصر المحذوفة!",
        showCancelButton: true,
        cancelButtonText: 'إلغاء',
        confirmButtonText: "نعم!",
        customClass: {
            confirmButton: "btn btn-danger",
            cancelButton: "btn btn-default"
        }
    }).then(function (result) {
        if (result.value) {
            KTApp.block("body");
            $.ajax({
                type: "DELETE",
                url: $this.attr('data-url'),
                data: {
                    _token: CSRF_TOKEN
                },
                success: function ($response) {
                    if ($response.status) {
                        $('.datatable').KTDatatable('reload');
                        notify('success', "تم الحذف بنجاح!");
                    }
                },
                complete: function (XHR) {
                    KTApp.unblock("body");
                },
                error: function ($response) {
                    KTApp.unblock("body")
                },
                dataType: 'JSON'
            });
        }
    });
});


function str_limit(string, length) {
    return string.length > length ?
        string.substring(0, length - 3) + "..." :
        string;
}

setInterval(function () {
    humanize_time()
}, 3000);
humanize_time();

function humanize_time() {
    $('.time[data-time]').each(function () {
        var $this = $(this),
            $date = $this.attr('data-time')
        $this.text(moment($date).fromNow())
    });
}

function refresh_tooltip() {
    $('body').tooltip({selector: '[data-toggle="tooltip"]'});
}

function img($path, $d) {
    if ($d) {
        return HOST_URL + '/thumb/' + $d + '/' + $path;
    } else
        return HOST_URL + '/' + $path;
}

function template($view, $ob) {
    temp = $('#' + $view).text().toString();
    $.each($ob, function ($k, $r) {
        temp = temp.split("{{" + $k + "}}").join($r);//.replace(new RegExp("{{" + $k + "}}"), $r);
    });
    return temp;
}

/********************Files Library************************/
var current_page = 1, per_page = 24;

$(document).on('click', '.__files', function (e) {
    e.preventDefault();
    $(this).addClass('current');
    $('#LibraryModal .modal-dialog').addClass('modal-lg');
    var $modal = $('#LibraryModal');
    $url = APP_URL + '/files';
    $.get($url, function (data, status) {
        $modal.find('.modal-content').html(data)
        $modal.modal();
    });
});

$(document).ready(function () {
});
$(document).on('click', ".library", function ($e) {
    if (!$e.target.closest('.options') && !$e.target.closest('.details')) {
        $('.library .uploads .details').addClass('d-none');
    }
});
$(document).on('click', '.droppable[data-type="images"] .postGallery .item .remove', function ($e) {
    $e.preventDefault();
    $(this).closest('.item').remove();
})
$(document).on('click', '.library .folder-list a', function ($e) {
    $e.preventDefault();
    var $this = $(this);
    if (!$this.hasClass('selected')) {
        $('.library .folder-list a').removeClass('selected');
        $this.addClass('selected');
        load_page(1, window.per_page);
    }
});
$(document).on('submit', '#library_search_form', function ($e) {
    $e.preventDefault();
    load_page(1, window.per_page);
});
$(document).on('dblclick', '.library .file', function ($e) {
    $e.preventDefault();
    var $this = $(this),
        $file = $this.find('.image img').closest('.file'),
        $img_path = $file.attr('data-path'),
        $desc = $file.attr('data-title'),
        $img = $('.__files.current'),
        $dimensions = $img.attr('data-dimensions') ? $img.attr('data-dimensions') : '345x250';
    $img.find('.__image_path').val($img_path)
    $img.find('.image-input-wrapper').css('background-image', 'url(' + img($img_path, $dimensions) + ')');
    $img.find('input[name="img_caption"]').val($desc);
    $('.__files.current').addClass('image-input-changed').removeClass('current');
    $('#LibraryModal').modal('hide');
});
$(document).on('click', '.library .uploads .pagination a', function ($e) {
    $e.preventDefault();
    var $this = $(this);
    load_page(getURLParameter('page', $this.attr('href')), window.per_page);
});

function load_page(page, per_page, after_ajax) {
    if (!page)
        page = window.current_page;
    if (!per_page)
        per_page = window.per_page;
    var $type = $('.library .folder-list a.selected').attr('data-type'), $this = this,
        $tag = $('.library .uploads .tag-list .tag.selected').attr('data-id'),
        $text = $('.library .uploads #library_search_form input[name="text"]').val();
    $type = $type ? $type : 'all';
    $tag = $tag ? $tag : '';
    $text = $text ? $text : '';
    $.ajax({
        type: "GET",
        url: APP_URL + '/files?action=load-more&page=' + page + '&per_page=' + per_page + '&type=' + $type + '&tag=' + $tag + '&text=' + $text,
        data: {ajax: 'true'},
        success: function ($response) {
            if ($response.status) {
                $('.library .uploads .files').empty();
                window.current_page = $response.page;
                if ($response.data.length) {
                    $.each($response.data, function (index, record) {
                        var $view = template('UploadedFile', record);
                        $('.library .uploads .files').append($view)
                    });
                } else {
                    $('.library .uploads .files').html('<p class="else">لا تتوفر نتائج حالياً</p>')
                }
                $('.library .uploads .row.pages').html($response.pagination);
                if (typeof after_ajax !== 'undefined') {
                    after_ajax();
                }
            } else {
                notify('error', $response.msg);
            }
        },
        dataType: 'JSON'
    });
}

var dz = $('.droppable[data-type="main_img"]').dropzone({
    paramName: "file",
    dictDefaultMessage: "",
    maxFilesize: 1000,
    timeout: 1000000000,
    url: APP_URL + "/files",
    addedfile: function (a, b, c) {
        $this = $(this.element);
        $this.addClass('dz-started')
        $this.append('<div class="progress" style="height: 4px;"><div class="progress-bar m--bg-danger" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div></div>');
    },
    uploadprogress: function (file, progress, bytesSent) {
        $this = $(this.element);
        $this.find('.progress .progress-bar').width(progress + '%')
    },
    sending: function (file, xhr, formData) {
        formData.append("_token", CSRF_TOKEN);
    },
    success: function (file, $response) {
        $this = $(this.element);
        if ($response.status) {
            $dimensions = $this.attr('data-dimensions') ? $this.attr('data-dimensions') : '345x250';
            $this.find('.__image_path').val($response.data.path)
            $this.find('.image-input-wrapper').css('background-image', 'url(' + img($response.data.path, $dimensions) + ')');
            $this.addClass('image-input-changed');
        } else {
            notify('error', $response.msg);
        }
    },
    complete: function (file) {
        $this = $(this.element);
        $this.find('.progress').remove();
        $this.removeClass('dz-started')
    }
});
$(document).on('click', '.droppable[data-type="main_img"] .remove-icon', function () {
    $img = $(this).closest('.droppable');
    $dimensions = $img.attr('data-dimensions') ? $img.attr('data-dimensions') : '345x250';
    $img.find('[type="hidden"]').val('')
    $img.find('img').attr('src', img('', $dimensions))
    $img.find('input[name="img_caption"]').val('')
});


$(document).on('submit', 'form.ajax', function ($e) {
    $e.preventDefault();
    var $form = $(this),
        $button = $($e.delegateTarget.activeElement);
    $form.addClass('was-validated');
    if ($form[0].checkValidity() === false) {
        $e.preventDefault();
        $e.stopPropagation();
        return false;
    }
    if ($form.attr('data-before-submit')) {
        window[$form.attr('data-before-submit')]();
    }
    submit_form($form, $form.serialize() + '&' + $button.attr('name') + '=' + $button.val());
})
$(document).on('click', '.toggle-status[data-url]', function () {
    var $this = $(this);
    if ($this.attr('data-status') == 1) {
        $this.attr('data-status', 0)
        $this.text('معطل');
        $this.removeClass('label-light-success');
        $this.addClass('label-light-warning');
    } else {
        $this.attr('data-status', 1)
        $this.text('فعال');
        $this.removeClass('label-light-warning');
        $this.addClass('label-light-success');
    }
    $.ajax({
        type: "POST",
        data: {'_token': CSRF_TOKEN},
        url: $this.attr('data-url'),
        success: function ($response) {

        }
    });
});
$(document).on('click', '[data-action="cancel"]', function (event) {
    event.stopPropagation();
    var $image_input = $(this).closest('.image-input'),
        $dimensions = $image_input.attr('data-dimensions');
    $image_input.find('.__image_path').val('');
    $image_input.find('.image-input-wrapper').css('background-image', 'url(' + img('uploads/images/default.jpg', $dimensions) + ')');
    $image_input.removeClass('image-input-changed');
});
$('.image-input').each(function () {
    var $this = $(this);
    if ($this.find('.__image_path').val()) {
        $this.addClass('image-input-changed');
    }
});
