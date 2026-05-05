<div class="m-portlet m-portlet--mobile droppable" data-type="images">
  <div class="m-portlet__head">
    <div class="m-portlet__head-caption">
      <div class="m-portlet__head-title">
        <h3 class="m-portlet__head-text">
          المزيد من الصور
        </h3>
      </div>
    </div>
    <div class="m-portlet__head-tools">
      <ul class="m-portlet__nav">
        <li class="m-portlet__nav-item">
          <a class="m-portlet__nav-link m-portlet__nav-link--icon __upload m-tooltip"
             title="مكتبة الملفات">
            <i class="la la-cloud-upload"></i>
          </a>
        </li>
      </ul>
    </div>
  </div>
  <div class="m-portlet__body">
    <div class="postGallery row">
      @if(isset($images))
        @foreach($images as $image)
          <div class="item col-sm-3 mb-4">
                                            <span class="remove"><i class="fa fa-times"></i>
                                            </span>
            <a href="{{ img($image['path']) }}" title="{{ $image['title'] }}" target="_blank">
              <img src="{{ img($image['path'],'300x300') }}" class="img-fluid">
              <input type="hidden" name="more_images[path][]" value="{{ $image['path'] }}">
              <input type="hidden" name="more_images[title][]" value="{{ $image['title'] }}">
            </a>
          </div>
        @endforeach
      @endif
    </div>
  </div>
</div>