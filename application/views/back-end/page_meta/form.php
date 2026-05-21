<link rel="stylesheet" href="/assets/css/select2.min.css">
<style>
    .label-file {
        cursor: pointer;
    }

    .file,
    .file-image,
    .file-audio {
        opacity: 0;
    }
 </style>
<link rel="stylesheet" href="/assets/css/sweetalert.css">
<link rel="stylesheet" href="/assets/css/admin/main.css">
<?php echo form_open_multipart('/admin/page_meta/form/'.$id);?>
    <input type="hidden" id="id" name="post[id]" hidden value="<?= (isset($id) && $id > 0) ? $id : '' ?>" />
    <div class="col-md-6">
        <div class="form-group row">
            <label class="label" for="title" style="font-size: 30px;font-weight:700">Page meta: <?= (isset($post)) ? $post['name'] : ''; ?></label>
        </div>
        <div class="form-group mb-3" style="text-align: center;">
            <label for="image">
                <img src="/<?= (isset($post) && $post['image'] != '') ? $post['image'] : 'images/avt.png' ?>" style="cursor:pointer" id="mainImage" width="300px" height="200px" alt=" ảnh sản page">
            </label>
            <p>Ảnh đại diện</p>
            <input type="file" style="width: 0;" accept="image/png, image/jpeg" onchange="document.getElementById('mainImage').src = window.URL.createObjectURL(this.files[0])" id="image" name="image">
        </div>
        <div class="form-group row">
            <label class="label" for="title">Tên</label>
            <input type="text" name="post[name]" value="<?= (isset($post)) ? $post['name'] : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="title">Đường dẫn</label>
            <input type="text" name="post[url]" value="<?= (isset($post)) ? $post['url'] : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="title">Meta title</label>
            <input type="text" name="post[meta_title]" value="<?= (isset($post)) ? $post['meta_title'] : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="title">Meta des</label>
            <input type="text" name="post[meta_des]" value="<?= (isset($post)) ? $post['meta_des'] : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="title">Meta keyword</label>
            <input type="text" name="post[keyword]" value="<?= (isset($post)) ? $post['keyword'] : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="title">Tiêu đề nội dung</label>
            <input type="text" name="post[title_content]" value="<?= (isset($post)) ? $post['title_content'] : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="title">Đường dẫn xem thêm</label>
            <input type="text" name="post[link_content]" value="<?= (isset($post)) ? $post['link_content'] : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="title">schema</label>
            <textarea name="post[schema]" id="schema" rows="10" class="form-control"><?= (isset($post) && $post['schema'] != '') ? $post['schema'] : '' ?></textarea>
        </div>
        <div class="form-group row">
            <label class="label" for="index">Hiển thị</label>
            <select name="post[index]" id="index" class="form-control">
                <option <?= (isset($post) && $post['index'] == 0) ?"selected" : '' ?> value="0">Ẩn</option>
                <option <?= (isset($post) && $post['index'] == 1) ?"selected" : '' ?> value="1">Hiển thị</option>
            </select> 
        </div>
        <div class="form-group row">
            <label class="label" for="title">Nội dung</label>
            <textarea name="post[content]" id="editor"><?= (isset($post) && $post['content'] != '') ? $post['content'] : '' ?></textarea>
        </div>
        <button type="submit" class="form-control btn btn-primary submit px-3"><?= ($id > 0)  ? "Sửa" : "Thêm mới" ?></button>
    </div>
   
</form>
<script src="/assets/js/jquery.validate.min.js"></script>
<script src="/assets/js/select2.min.js"></script>
<script src="/assets/js/sweetalert.min.js"></script>
<script src="/ckeditor/ckeditor.js"></script>
<script defer type="text/javascript">
    CKEDITOR.replace('post[content]');
    
    $('.file').change(function(e) {
        var id = $(this).attr('data-id')
        file = this.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function (event) {
                $("#"+id).attr("src", event.target.result);
            };
            reader.readAsDataURL(file);
        }
    });
</script>
