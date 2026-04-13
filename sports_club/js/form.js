document.getElementById("dob").addEventListener("change", function(){

    let dob = new Date(this.value);
    let today = new Date();

    let age = today.getFullYear() - dob.getFullYear();
    document.getElementById("age").value = age;
});

// Mobile validation

document.getElementById("mobile").addEventListener("input", function () {
    if (!/^\d{10}$/.test(this.value)) {
        this.style.border = "2px solid red";
    } else {
        this.style.border = "2px solid green";
    }
});

// Image comprasion

function compressImage(file) {
    return new Promise((resolve) => {
        let reader = new FileReader();
        reader.readAsDataURL(file);

        reader.onload = function (event) {
            let img = new Image();
            img.src = event.target.result;

            img.onload = function () {
                let canvas = document.createElement("canvas");
                let ctx = canvas.getContext("2d");

                let width = 800;
                let height = (img.height / img.width) * width;

                canvas.width = width;
                canvas.height = height;

                ctx.drawImage(img, 0, 0, width, height);

                canvas.toBlob((blob) => {
                    resolve(blob);
                }, "image/jpeg", 0.7);
            };
        };
    });
}

// Ajax submition

document.getElementById("athleteForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    let response = await fetch("Backend/api/register.php", {
        method: "POST",
        body: formData
    });

    let result = await response.text();
    alert(result);
});
