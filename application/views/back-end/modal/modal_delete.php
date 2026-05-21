<div class="modal fade" id="show-delete" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Thông báo xóa dữ liệu</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <h5>Bạn có muốn xóa <span style="color: blue;font-weight: bold;" class="text-name"></span> không?</h5>                                     
        </div>
        <input type="hidden" class="form-control ingredient-level-box-id">
        <input type="hidden" value="" id="url">
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
            <button type="button" class="btn btn-primary btn-delete" data-id="">Đồng ý</button>
        </div>
        </div>
    </div>
</div>  
<script>
    function deleteData(name, id, url) {
        $("#show-delete").modal("show")
        $(".text-name").text(name)
        $(".btn-delete").attr("data-id", id)
        $("#url").val(url)
    }
    $(".btn-delete").click(function() {
        var id = $(this).attr("data-id");
        var url =  $("#url").val()
        $("#show-delete").modal("hide")
        $.ajax({
            type: 'POST',
            url: url,
            data: {
                id:id,
            },
            success: (response) => {
                var data = JSON.parse(response)
                $(".box-"+id).remove()
                if(data.success) {
                    Swal.fire({
                        title: "Xóa thành công",
                        icon: "success"
                    });
                }
            }
        });
    })
</script>