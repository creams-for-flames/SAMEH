<script type="text/html" id="File">
    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
        <div class="file draggable" data-id="@{{id}}" data-title="@{{original_name}}" data-path="@{{path}}" data-type="@{{type}}">
            @{{icon}}
            <div class="file-name">
                <button tooltip-placement="top" uib-tooltip="تحرير" class="edit-file btn btn-success btn-circle" type="button">
                    <i class="fa fa-edit"></i>
                </button>
                @{{original_name}} <br/>
                <small>@{{size}}</small>
            </div>
        </div>
    </div>
</script>
<script type="text/html" id="UploadedFile">
    <div class="col-xl-2 col-lg-3 col-md-3 col-sm-4 col-xs-6">
        <div class="swal-item file draggable" data-id="@{{id}}" data-title="@{{original_name}}" data-path="@{{path}}" data-type="@{{type}}" >
            @{{icon}}
            <div class="file-name">
                <span class="title swal-title">@{{original_name}}</span> <br/>
                <small>@{{size}}</small>
            </div>
            <div class="options">
                <a class="preview" href="{{ url('') }}/@{{path}}" target="_blank" tooltip-placement="top" uib-tooltip="معاينة"><i class="fa fa-eye"></i></a>
                <a data-href="{{ route('admin.files.index') }}/@{{id}}" class="confirm delete" data-after-delete="load_page" tooltip-placement="top" uib-tooltip="حذف"><i class="fa fa-times"></i></a>
            </div>
        </div>
    </div>
</script>
<div class="library p0">
    <div class="tabs-container">
        <div class="tab-content">
            <div id="library_uploads">
                <div class="panel-body uploads m--padding-20">
                    <div class="row">
                        <div class="col-lg-12">
                            <div id="library_upload" class="mb-4">
                                <div class="dropzone dropzone-default dropzone-success" id="library">
                                    <div class="dropzone-msg dz-message needsclick">
                                        <h3 class="dropzone-msg-title">Drop files here or click to upload.</h3>
                                        <span class="dropzone-msg-desc">Only image, pdf and psd files are allowed for upload</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-md-4 col-sm-4">
                            <div class="ibox float-e-margins">
                                <div class="ibox-content">
                                    <div class="file-manager">
                                        <h5>المجلدات</h5>
                                        <ul class="folder-list" style="padding: 0">
                                            <li>
                                                <a href="javascript:;" data-type="all" class="selected"><i class="fa fa-folder"></i> الكل</a>
                                            </li>
                                            <li>
                                                <a href="javascript:;" data-type="image"><i class="fa fa-folder"></i> الصور</a>
                                            </li>
                                            <li>
                                                <a href="javascript:;" data-type="document"><i class="fa fa-folder"></i> المستندات</a>
                                            </li>
                                            <li>
                                                <a href="javascript:;" data-type="video"><i class="fa fa-folder"></i> الفيديو</a>
                                            </li>
                                            <li>
                                                <a href="javascript:;" data-type="track"><i class="fa fa-folder"></i> الصوت</a>
                                            </li>
                                            <li>
                                                <a href="javascript:;" data-type="compress"><i class="fa fa-folder"></i> مضغوط</a>
                                            </li>
                                        </ul>
                                        <div class="hr-line-dashed"></div>
                                        <div class="library_buttons">
                                            {{--                                            <button class="add_to_editor d-none btn btn-block btn-success btn-sm" type="submit">--}}
                                            {{--                                                <strong>اضافة للمحرر</strong></button>--}}
                                            <button class="set_main_img d-none btn btn-block btn-success btn-sm" type="submit">
                                                <strong>تعيين</strong></button>
                                            {{--                                            <button class="add_to_more_images d-none btn btn-block btn-success btn-sm" type="submit">--}}
                                            {{--                                                <strong>اضافة للمزيد من الصور</strong></button>--}}
                                            {{--                                            <button class="add_to_gallery d-none btn btn-block btn-success btn-sm" type="submit">--}}
                                            {{--                                                <strong>اضافة للألبوم</strong></button>--}}
                                        </div>
                                        <div class="details d-none clearfix">
                                            <div class="hr-line-dashed"></div>
                                            {{--<h3 class="m-t-none m-b">8.jpg</h3>--}}
                                            <form method="post">
                                                @csrf
                                                @method('PUT')
                                                <div class="form-group"><label>الإسم</label>
                                                    <input type="text" placeholder="الإسم" class="form-control desc_data m-input--square" name="title">
                                                </div>
                                                <div class="form-group">
                                                    <label>الرابط</label>
                                                    <a class="single-line link_data" target="_blank" href="#"></a>
                                                </div>
                                                <button class="save btn btn-block btn-success btn-block m-btn--square" type="submit">
                                                    <strong>تحديث البيانات</strong></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-10 col-md-8 col-sm-8">
                            <div class="files row">
                                @foreach($items as $r)
                                    <div class="col-xl-2 col-xl-2 col-lg-3 col-md-3 col-sm-4 col-xs-6 item">
                                        <div class="swal-item file draggable" data-id="{{ $r->id }}" data-title="{{ $r->original_name }}" data-type="{{ $r->type }}" data-path="{{ $r->path }}">
                                            {!! $r->icon !!}
                                            <div class="file-name">
                                                <span class="title swal-title">{{ $r->original_name }}</span> <br/>
                                                <small>{{ size_format($r->size) }}</small>
                                            </div>
                                            <div class="options">
                                                <a class="preview" href="{{ url($r->path.'') }}" target="_blank" ><i class="far fa-eye"></i></a>
                                                <a class="edit" href="/" tooltip-placement="top" uib-tooltip="تحرير"><i class="fa fa-pencil-alt"></i></a>
                                                <a href="javascript:;" data-href="{{ route('admin.files.destroy',$r) }}" class="confirm delete" data-after-delete="load_page" tooltip-placement="top" uib-tooltip="حذف"><i class="fa fa-times"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="row pages">
                                {{ $result_set->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    Dropzone.autoDiscover = false;
    if ($('#library').length) {
        var libraryDropzone = new Dropzone("#library", {
            paramName: "file",
            dictDefaultMessage: "اسقط الملفات لرفعها",
            maxFilesize: 1000,
            url:  "{{ route('admin.files.store') }}"
        });
        libraryDropzone.on("sending", function (file, xhr, formData) {
            formData.append("watermarked", ($('#watermarked').is(':checked') ? 1 : 0));
            formData.append("_token", CSRF_TOKEN);
        });
        libraryDropzone.on("success", function (file, $response) {
            if ($response.status) {
                var $view = template('File', $response.data);
                $('.library .upload .files').append($view)
                libraryDropzone.removeFile(file);
            } else {
                if ($response.msg)
                    notify('error', $response.msg);
            }
        });
        libraryDropzone.on("complete", function (file) {
            if (this.getUploadingFiles().length === 0 && this.getQueuedFiles().length === 0) {
                load_page(window.current_page, window.per_page);
            }
            $('#library_upload .files .file:first').trigger("dblclick").addClass('selected');
        });
    }
</script>
