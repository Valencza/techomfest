function custom_template(obj) {
    console.log(obj); // Debugging line
    let data = $(obj.element).data();
    let text = $(obj.element).text();
    if (data && data['img_src']) {
        let img_src = data['img_src'];
        let template = $("<div style='display: flex; align-items: center;'><img src='" + img_src + "' style='width:50px; height:50px; margin-right:10px;' class='rounded-circle' /><span style='font-weight: 700;'>" + text + "</span></div>");
        return template;
    }
    return text; // Fallback to plain text if no image data
}

$(document).ready(function() {
    let options = {
        templateSelection: custom_template,
        templateResult: custom_template,
        minimumResultsForSearch: Infinity // Optional: hide search box
    }

    $('#picture_select').select2(options);
    // Adjust the height of the select2 container
    $('.select2-container--default .select2-selection--single').css({
        'height': '70px',
        'display' : 'flex',
        'align-items' : 'center',
    });

});
