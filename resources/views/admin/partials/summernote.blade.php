{{-- Summernote editor, used by every textarea marked data-rich (see admin-rich.js) and by the policy, content and feature editors --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.js"></script>
<script src="{{ asset('assets/js/admin-rich.js') }}?v={{ filemtime(public_path('assets/js/admin-rich.js')) }}"></script>
