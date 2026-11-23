document.querySelectorAll(".type-challenge-dropdown-menu .dropdown-item")
    .forEach(item => {
        item.addEventListener("click", function (e) {
            e.preventDefault();
            const selectedValue = this.id;
            document.querySelector("input#type-challenge-hidden").value = selectedValue;
            document.querySelector("#type-challenge-form").submit();
        });
    });

function updateDropdownTitleAndFetch() {
    const selectedValue = $("input#type-challenge-hidden").val();
    const selectedText = $("#" + selectedValue).text();
    $("#type-challenge-dropdown").text(selectedText);
    fetchRankData();
}

function fetchRankData() {
    const material = $("#materials-selected").val();
    const classId = $("#class-selected").val();
    const type = $("input#type-challenge-hidden").val();

    $.ajax({
        url: `leaderboard/get-rank/${type}/${material}/${classId}`,
        method: 'GET',
        success: function (res) {
            $("#th-point").text(type === "reguler" ? "xp point" : "star");

            if (!res.data || res.data.length === 0) {
                $(".top3-container").html(`
                    <div class="text-center w-100 py-4">Top 3 belum tersedia.</div>
                `);

                $("#table-rank tbody").empty().append(`
                    <tr><td colspan="5" class="text-center">Belum ada data peringkat.</td></tr>
                `);

                return;
            }

            renderRankTable(res.data, $("#table-rank tbody").empty(), type);
        },
        error: function (xhr, status, error) {
            console.log("Fetch Rank Error:", error);
        }
    });
}

function renderRankTable(data, tbody, type) {
    data.forEach((item, index) => {
        const row = $("<tr></tr>");

        row.append(createCell('rank', index + 1));
        row.append(createCell('username', item.name));

        if (type === 'reguler') {
            row.append(createCell('xp_point', item.xp_point));
        } else {
            const starCell = $('<td class="xp_point"></td>');
            displayStars(item.star, starCell[0]);
            row.append(starCell);
        }

        row.append(createCell('xp_point', item.session));
        row.append(createCell('xp_point', item.level));

        tbody.append(row);
    });
}

function createCell(className, content) {
    return $(`<td class="${className}">${content}</td>`);
}

function displayStars(revenue, container) {
    let stars = Math.round(revenue * 2) / 2;
    let fullStars = Math.floor(stars);
    let halfStars = stars % 1 !== 0;
    let emptyStars = 3 - fullStars - (halfStars ? 1 : 0);

    let starHtml = '';
    for (let i = 0; i < fullStars; i++) {
        starHtml += '<i class="bx bxs-star"></i>'
    }

    if (halfStars) {
        starHtml += '<i class="bx bxs-star-half"></i>'
    }

    for (let i = 0; i < emptyStars; i++) {
        starHtml += '<i class="bx bx-star"></i>'
    }

    container.innerHTML = starHtml;
}
