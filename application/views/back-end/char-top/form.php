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
<?php echo form_open_multipart('/admin/char-top/form/'.$id);?>
    <input type="hidden" id="id" name="name[id]" hidden value="<?= (isset($id) && $id > 0) ? $id : '' ?>" />
    <div class="col-md-6">
        <div class="form-group row">
            <label class="label" for="title">Tiêu đề</label>
            <input type="text" name="charTop[title]" value="<?= (isset($charTop)) ? $charTop->title_name : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="title">Tên</label>
            <input type="text" name="charTop[name]" value="<?= (isset($charTop)) ? $charTop->name : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="name">Đường dẫn</label>
            <input type="text" name="charTop[link_redirect]" value="<?= (isset($charTop)) ? $charTop->link_redirect : ''; ?>" class="form-control" />
        </div>
        <button type="submit" class="form-control btn btn-primary submit px-3"><?= ($id > 0)  ? "Sửa" : "Thêm mới" ?></button>
    </div>
   
</form>
<script src="/assets/js/jquery.validate.min.js"></script>
<script src="/assets/js/select2.min.js"></script>
<script src="/assets/js/sweetalert.min.js"></script>
<script src="/ckeditor/ckeditor.js"></script>
<script defer type="text/javascript">
    CKEDITOR.replace('description');
    CKEDITOR.replace('content');
</script>
