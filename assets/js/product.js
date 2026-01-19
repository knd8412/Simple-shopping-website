var editForm = $(".edit");

function removeProduct(id){
    if(confirm("آیا از حذف این محصول اطمنان دارید؟")){
    var result = false;
    var jqxhr = $.ajax({
        url : "deleteProduct.php",
        method : "POST" ,
        data : {
            "id" : id
        }
    });
    jqxhr.done(function (response)
    {
        console.log(response);
        if(response == 1) {
            window.location.reload();
        }
    });
    jqxhr.fail(function(obj) {
        console.log(obj);
    });
}}


function searchProduct(id){
    var jqxhr = $.ajax({
        url : "search-product.php",
        method : 'POST' ,
        data : {"id" : id}
    });
    jqxhr.done(function(response){
        console.log(response);
        if(response){
            var product = JSON.parse(response);
            editForm.find("[name=id]").val(product['id']);
            editForm.find("[name=imageId]").val(product['imageId']);
            editForm.find("[name=name]").val(product['productName']);
            editForm.find("[name=color]").val(product['color']);
            editForm.find("[name=price]").val(product['price']);

            var newElement = $("<option></option>",{
                "data-id" : product['id'],
                value: product['id'],
                text: product['brand']
            });

            editForm.find("[name=brand]").append(newElement).attr("disabled","disabled");


            editForm.find("input[type=file]").addClass("sr-only").attr("disabled","disabled");
            editForm.find("label").addClass("sr-only");

            var productImageWrapper = $("<div></div>",{
                class: "product-image-wrapper"
            })
            var productImage = $("<img />",{
                src : product['src'],
                alt : 'عکس',
                class : "editImage"
            });
            var productDeleteImage = $("<div></div>",{
                class : "delete-image",
                html : "<span>&times;</span>",
                "data-src" : product['src'],
                "onclick" : `deleteImage(this)`,
            });
            var editButton = editForm.find("[type=submit]");
            editButton.val("اعمال تغییرات");
            productImageWrapper.append(productImage);
            productImageWrapper.append(productDeleteImage);
            productImageWrapper.insertBefore(editButton);

            editForm.slideDown();
        }
    });
}
function deleteImage(element){
    var $this = $(element);

            $this.parents(".product-image-wrapper").remove();
            editForm.find("input[type=file]").removeClass("sr-only").removeAttr("disabled");
            editForm.find("label").removeClass("sr-only");

    };

