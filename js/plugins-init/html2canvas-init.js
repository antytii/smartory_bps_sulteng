function doCapture() {
    // html2canvas(document.getElementById("sticker")).then(function (canvas) {
    //     var ajax = new XMLHttpRequest();
    //     ajax.open("POST", "/save-sticker", true);
    //     ajax.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    //     ajax.setRequestHeader("X-CSRF-TOKEN", $('meta[name="csrf-token"]').attr('content'));
    //     ajax.send("image=" + canvas.toDataURL());

    //     ajax.onreadystatechange = function() {
    //         if (this.readyState == 4 && this.status == 200) {
    //             console.log(this.responseText);
    //         }
    //     }
    // })

    html2canvas(document.getElementById("sticker")).then(function (canvas) {
        var KodeBarang = document.getElementById("KodeBarangi").value;
        downloadImage(canvas.toDataURL(), KodeBarang +"_stickerInvent.png");
    })
}

function downloadImage(uri, filename){
    var link = document.createElement('a');
    if(typeof link.download !== 'string') {
        window.open(uri);
    } else {
        link.href = uri;
        link.download = filename;
        accountForFirefox(clickLink, link);
    }
}

function clickLink(link) {
    link.click();
}

function accountForFirefox(click){
    var link = arguments[1];
    document.body.appendChild(link);
    click(link);
    document.body.removeChild(link);
}
