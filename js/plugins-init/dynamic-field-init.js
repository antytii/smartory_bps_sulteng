$(document).ready(function () {
    var id = document.getElementById("num1").value;
    $('#add1').on('click', function () {
        id++;
        var html = '';
        html += '<tr>';
        html += '<td><input type="text" name="SubKategori[' + id + ']" class="form-control"></td>';
        html += '<td><button type="button" name="remove1" id="remove1" class="btn btn-danger"><i class="fa fa-times"></i></button></td>';
        html += '</tr>';

        $('tbody').append(html);
    })

    $(document).on('click', '#remove1', function () {
        $(this).closest('tr').remove();
    });
})

$(document).ready(function () {
    var id = document.getElementById("num3").value;
    $('#add3').on('click', function () {
        id++;
        var html = '';
        html += '<tr>';
        html += '<td></td>';
        html += '<td><input type="text" name="SubKategori[' + id + ']" class="form-control"><input type="text" name="KodeSubKategori['+ id +']" class="form-control" value="" hidden></td>';
        html += '<td><button type="button" name="remove1" id="remove3" class="btn btn-danger"><i class="fa fa-times"></i></button></td>';
        html += '</tr>';

        $('tbody').append(html);
    })

    $(document).on('click', '#remove3', function () {
        $(this).closest('tr').remove();
    });
})
