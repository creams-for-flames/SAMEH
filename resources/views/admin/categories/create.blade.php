<form action="{{ route('admin.categories.store') }}" class="ajax needs-validation"
      data-after-submit="after_submit" novalidate data-notify="true">
    @csrf
    <div class="offcanvas-wrapper mb-5 scroll-pull">
        <div class="form-group">
            <label>العنوان (عربي)</label>
            <input type="text" class="form-control" placeholder=""
                   name="ar_title" required>
        </div>
        <div class="form-group">
            <label>العنوان (english)</label>
            <input type="text" class="form-control" placeholder=""
                   name="en_title" required>
        </div>
        <div class="form-group">
            <label>عنوان لطيف (عربي)</label>
            <input type="text" class="form-control" placeholder=""
                   name="ar_slogan" >
        </div>
        <div class="form-group">
            <label>عنوان لطيف (english)</label>
            <input type="text" class="form-control" placeholder=""
                   name="en_slogan" >
        </div>
        <div class="form-group">
            <label>الوصف (عربي)</label>
            <textarea name="ar_description" id="" cols="30" rows="3"
                      class="form-control"></textarea>
        </div>
        <div class="form-group">
            <label>الوصف (english)</label>
            <textarea name="en_description" id="" cols="30" rows="3"
                      class="form-control"></textarea>
        </div>
        <div class="form-group">
            <label class="col-3 col-form-label">النوع</label>
            <select class="form-control" name="type" id="category_type">
                @foreach(__('categories.types') as $k=>$title)
                    <option value="{{ $k }}">{{ $title }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group row m-0">
            <label class="col-3 col-form-label">فعال</label>
            <div class="col-3">
															<span class="switch switch-sm switch-icon">
																<label>
                                  <input type="hidden" name="status" value="0">
																	<input type="checkbox" checked="checked"
                                                                           name="status" value="1">
																	<span></span>
																</label>
															</span>
            </div>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary la-pull-left ml-2">حفظ</button>
            <a href="javascript:$('#createCategoryModal').modal('hide')" type="button"
               class="btn btn-secondary la-pull-left">اغلاق</a>
        </div>
    </div>
</form>
<script>
    $('#category_type').select2({ width: '100%' });
</script>
