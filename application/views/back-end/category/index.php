<link rel="stylesheet" href="/assets/css/admin/main.css">
<style>
    .order {
        width: 50px;
        padding-right: 0px;
        padding-left: 10px;
        text-align: center;
    }
</style>
<div class="change_content">
    <ul class="change_content_ul">
        <li class="change_content_li" data-active="1"><?php echo $title ?></li>
    </ul>
    <div class="main_change">
        <div class="doing">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <a class="btn btn-primary" href="/admin/category/form/0">Thêm mới<a>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 50px;">STT</th>
                                        <th class="text-center" style="width: 50px;">ID</th>
                                        <th>Tên</th>
                                        <th>URL SEO</th>
                                        <th>Tiêu đề</th>
                                        <!-- <th style="width: 400px;">Meta Des</th> -->
                                        <!-- <th>Keyword</th> -->
                                        <th>Ngày đăng</th>
                                        <th>Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($list as $key  => $val) { ?>
                                        <tr class="box-<?=$val['id']?>">
                                            <td class="text-center"><input type="number" class="form-control order" value="<?= $val["order"] ? $val["order"] : $key+1; ?>" data-id="<?=$val["id"]?>"></td>
                                            <td class="text-center"><?= $val['id']; ?></td>
                                            <td><?= $val['name'] ?></td>
                                            <td><?= $val['slug'] ?></td>
                                            <td><?= $val['title'] ?></td>
                                            <!-- <td><?= $val['meta_des'] ?></td>
                                            <td><?= $val['keyword'] ?></td> -->
                                            <td><?= date('d-m-Y', strtotime($val['created_at'])) ?></td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="/admin/category/form/<?= $val['id']; ?>">
                                                        <button style="font-size: 16px;" class="btn btn-primary" type="button" data-toggle="tooltip" title="Sửa danh mục"><i class="fa fa-pencil"></i> Sửa</button>
                                                    </a>
                                                    <a class="btn btn-danger" style="margin-left: 20px;" onclick="deleteData('<?= $val['name']; ?>', <?= $val['id']; ?>, '/admin/category/delete')">Xóa</a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>                                               
</div>
<?php  $this->load->view("back-end/modal/modal_delete"); ?>
<script>
    $(".order").change(function() {
        var id = $(this).attr("data-id")
        var value = $(this).val()
        $.ajax({
            url: '/Category/updateOrder',
            type: 'POST',
            dataType: 'json',
            data: {
                id:id,
                order:value
            }
        }).done(function(ketqua) { 

        })
    })
</script>