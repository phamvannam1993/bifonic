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
    .form-chars {
        padding: 20px;
        border: 1px solid;
        margin-bottom: 20px;
    }
    .form-chars a { 
        width: 200px;
    }
    .icon-delete {
        width: 20px;
        position: absolute;
        right: 15px;
        margin-top: -50px;
        cursor: pointer;
    }
 </style>
<link rel="stylesheet" href="/assets/css/sweetalert.css">
<link rel="stylesheet" href="/assets/css/admin/main.css">
<?php echo form_open_multipart('/admin/category/form/'.$id);?>
    <input type="hidden" id="id" name="name[id]" hidden value="<?= (isset($id) && $id > 0) ? $id : '' ?>" />
    <div class="col-md-6">
    <div class="form-group mb-3" style="text-align: center;">
        <label for="image">
            <img src="/<?= (isset($category) && $category->image != '') ? $category->image : 'assets/images/kituhay-logo.png' ?>" style="cursor:pointer" id="mainImage" width="300px" height="200px" alt=" ảnh sản phẩm">
        </label>
        <p>Ảnh đại diện</p>
        <input type="file" style="width: 0;" accept="image/png, image/jpeg" onchange="document.getElementById('mainImage').src = window.URL.createObjectURL(this.files[0])" id="image" name="image">
    </div>
        <div class="form-group row">
            <label class="label" for="title">Tên</label>
            <input type="text" name="category[name]" value="<?= (isset($category)) ? $category->name : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="title">Nhập URL SEO</label>
            <input type="text" name="category[slug]" value="<?= (isset($category)) ? $category->slug : ''; ?>" class="form-control" />
        </div>
    <div class="form-group row">
        <label class="label" for="name">Chuyên mục cha</label>
        <select name="category[parent]" id="category[parent]" class="form-control">
            <option value="0">Chọn chuyên mục</option>
            <?php
            $categories = chuyen_muc(['parent' => 0]);
            foreach ($categories as $key => $val) { ?>
                <option <?= (isset($category) &&  $category->parent == $val['id']) ? 'selected' : '' ?> value="<?= $val['id'] ?>"><?= $val['name'] ?></option>
            <?php } ?>
        </select>
    </div>
        <div class="form-group row">
            <label class="label" for="title">Mô tả tên</label>
            <input type="text" name="category[title_name]" value="<?= (isset($category)) ? $category->title_name : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="name">Chọn màu</label>
            <select class="form-select form-control" name="category[color]">
                <?php foreach($listColor as $key => $value) { ?>
                    <option value="<?php echo $key ?>" <?php echo isset($category->color) && $category->color == $key ? 'selected' : "" ?>><?php echo $value?></option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group row">
            <label class="label" for="name">Nhập SVG ICON</label>
            <textarea name="category[svg]" class="form-control" rows="1"><?= (isset($category)) ? $category->svg : ''; ?></textarea>  
        </div>
        <div class="form-group row">
            <label class="label" for="title">Tiêu đề</label>
            <input type="text" name="category[title]" value="<?= (isset($category)) ? $category->title : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="meta_des">Meta Des</label>
            <input type="text" name="category[meta_des]" value="<?= (isset($category)) ? $category->meta_des : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="keyword">Keyword</label>
            <input type="text" name="category[keyword]" value="<?= (isset($category)) ? $category->keyword : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="name">Mô tả</label>
            <textarea name="category[description]" id="description" class="form-control" rows="1"><?= (isset($category)) ? $category->description : ''; ?></textarea>  
        </div>
        <div class="form-group row">
            <label class="label" for="name">Nội dung</label>
            <textarea name="category[content]" id="content" class="form-control" rows="1"><?= (isset($category)) ? $category->content : ''; ?></textarea>  
        </div>
        
        <div class="form-group row">
            <label class="label" for="meta_des">Schemna</label>
            <textarea name="category[schema]"  class="form-control" style="min-height: 200px;"><?= (isset($category)) ? $category->schema : ''; ?></textarea> 
        </div>
        <div class="form-chars">
            <?php if(!empty($category->chars)) { $index = 0 ;foreach($category->chars as $key => $char) {  ?>
            <div class="box-char">
                <div class="form-group row">
                    <label class="label" for="title">Tiêu đề</label>
                    <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100" viewBox="0 0 30 30" class="icon-delete">
                        <path d="M 14.984375 2.4863281 A 1.0001 1.0001 0 0 0 14 3.5 L 14 4 L 8.5 4 A 1.0001 1.0001 0 0 0 7.4863281 5 L 6 5 A 1.0001 1.0001 0 1 0 6 7 L 24 7 A 1.0001 1.0001 0 1 0 24 5 L 22.513672 5 A 1.0001 1.0001 0 0 0 21.5 4 L 16 4 L 16 3.5 A 1.0001 1.0001 0 0 0 14.984375 2.4863281 z M 6 9 L 7.7929688 24.234375 C 7.9109687 25.241375 8.7633438 26 9.7773438 26 L 20.222656 26 C 21.236656 26 22.088031 25.241375 22.207031 24.234375 L 24 9 L 6 9 z"></path>
                    </svg>
                    <input type="text" name="chars[<?=$index?>][title]" value="<?=$char["title"]?>" class="form-control" />
                </div>
                <div class="form-group row">
                    <label class="label" for="conent">Nội dung</label>
                    <input type="text" name="chars[<?=$index?>][char]" value="<?=$char["char"]?>" class="form-control" />
                </div>
                <div class="form-group row">
                    <label class="label" for="conent">Mô tả</label>
                    <input type="text" name="chars[<?=$index?>][description]" value="<?=$char["description"]?>" class="form-control" />
                </div>
            </div>
            <?php $index++; } }  ?>
            <a class="form-control btn btn-primary px-3 btn-add-char">Thêm mới ký tự</a>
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
    var index = <?=count($category->chars)?>;
    $(".btn-add-char").click(function() {
        index++
        var html =  `
            <div class="box-char">
                <div class="form-group row">
                    <label class="label" for="title">Tiêu đề</label>
                    <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100" viewBox="0 0 30 30" class="icon-delete">
                        <path d="M 14.984375 2.4863281 A 1.0001 1.0001 0 0 0 14 3.5 L 14 4 L 8.5 4 A 1.0001 1.0001 0 0 0 7.4863281 5 L 6 5 A 1.0001 1.0001 0 1 0 6 7 L 24 7 A 1.0001 1.0001 0 1 0 24 5 L 22.513672 5 A 1.0001 1.0001 0 0 0 21.5 4 L 16 4 L 16 3.5 A 1.0001 1.0001 0 0 0 14.984375 2.4863281 z M 6 9 L 7.7929688 24.234375 C 7.9109687 25.241375 8.7633438 26 9.7773438 26 L 20.222656 26 C 21.236656 26 22.088031 25.241375 22.207031 24.234375 L 24 9 L 6 9 z"></path>
                    </svg>
                    <input type="text" name="chars[`+index+`][title]" value="" class="form-control" />
                </div>
                <div class="form-group row">
                    <label class="label" for="conent">Nội dung</label>
                    <input type="text" name="chars[`+index+`][char]" value="" class="form-control" />
                </div>
                <div class="form-group row">
                    <label class="label" for="conent">Mô tả</label>
                    <input type="text" name="chars[`+index+`][description]" value="" class="form-control" />
                </div>
            </div>
        `
        $(html).insertBefore(".btn-add-char")
    })
    $("body").on("click", ".icon-delete", function() {
        $(this).closest(".box-char").remove()
    })
</script>
