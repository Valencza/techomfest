window.ExpressionLogger = (() => {
    function save({
        baseUrl,
        idUjianPeserta,
        idSoal = null,
        idBacaan = null,
        expression,
        confidence,
        canvas,
        timer = "00:00:00",
        argumen = null,
    }) {
        if (!expression || confidence === null || confidence === undefined) {
            return;
        }

        if (!canvas) {
            return;
        }

        canvas.toBlob(
            function (blob) {
                const formData = new FormData();

                formData.append("image", blob, "face.jpg");
                formData.append("idUjianPeserta", idUjianPeserta);
                formData.append("idSoal", idSoal);
                formData.append("idBacaan", idBacaan);
                formData.append("expression", expression);
                formData.append("confidence", confidence);
                formData.append("timer", timer);
                formData.append("argumen", argumen);

                $.ajax({
                    type: "POST",
                    url: baseUrl + "peserta/ujian/saveLogExpression",
                    data: formData,
                    processData: false,
                    contentType: false,

                    success: function (res) {
                        // console.log("[ExpressionLogger] Saved:", expression);
                    },

                    error: function (xhr) {
                        console.error("[ExpressionLogger] Error:", xhr);
                    },
                });
            },
            "image/jpeg",
            0.9,
        );
    }

    return { save };
})();
