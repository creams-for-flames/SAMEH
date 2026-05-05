<link href="{{ asset('metronic7/plugins/custom/summernote/summernote-bs4.min.css') }}" rel="stylesheet">
<script src="{{ asset('metronic7/plugins/custom/summernote/summernote-bs4.js') }}"></script>
<script src="{{ asset('metronic7/plugins/custom/summernote/lang/summernote-ar-AR.min.js') }}"></script>
<script>
    $('.editor').each(function(){
       $(this).summernote({
           minHeight: 400,
           lang:'ar-AR'
       });
    });
</script>
