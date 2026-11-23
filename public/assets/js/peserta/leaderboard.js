function updateURLParam(key, value) {
    const url = new URL(window.location.href);
    url.searchParams.set(key, value);
    window.history.pushState({}, '', url);
}

function renderMaterials (menu, materials) {
    const materialsSelect = $("#materials-selected");
    const selectedBefore = materialsSelect.val();

    materialsSelect.empty();

    const getMaterials = menu !== "generation" ? materials["reguler"] : materials["battle_exam"];

    materialsSelect.append(new Option("All Materials", "all"));
    $.each(getMaterials, function (id, name) {
        materialsSelect.append(new Option(name, id));
    });

    if(selectedBefore && getMaterials.hasOwnProperty(selectedBefore)) {
        materialsSelect.val(selectedBefore);
    }else{
        materialsSelect.val("all");
    }

    fetchRankData();
}

function fetchRankData() {
    let materialId = $('#materials-selected').val();
    let type = $(".leaderboard a.active").attr('id');

    $("#th-point").text(type !== "generation" ? "xp point" : "star");
    $("#user-point .title-point").text(type !== "generation" ? "Xp Point:" : "Star:");

    $.ajax({
        url: `leaderboard/get-rank/${type}/${materialId}`,
        type: 'GET',
        success: function(res) {
            console.log(res);
            const {
                dataUserRank,
                userRank,
                data
            } = res;

            const crown = $(".sidebar-avatar-img .crown");
            const medals = ["#medal-1", "#medal-2", "#medal-3"];

            const showMedal = userRank > 0 && userRank <= 3;
            crown.toggleClass("d-none", userRank !== 1);
            medals.forEach((medal, i) => $(medal).toggleClass("d-none", userRank !== i + 1));

            if (!res.data || res.data.length === 0) {
                crown.addClass("d-none");
                medals.forEach(medal => $(medal).addClass("d-none"));

                $(".top3-container").html(`
                    <div class="text-center w-100 py-4">Top 3 belum tersedia.</div>
                `);

                $("#table-rank tbody").empty().append(`
                    <tr><td colspan="7" class="text-center">Belum ada data peringkat.</td></tr>
                `);

                // Bersihkan tampilan user rank
                displayUserRank('-', {
                    steps: '-',
                    time_total: '-',
                    session: '-',
                    xp_point: '-',
                    star: '-'
                });
                return;
            }

            displayUserRank(userRank, dataUserRank);
            displayRankTable(data, $("#table-rank tbody").empty(), type);
            displayTop3(data.slice(0, 3));
        }
    })
}

function displayRankTable(data, tbody, type) {
    data.forEach((item, index) => {
        const row = $("<tr></tr>");

        row.append(createCell('rank', index + 1));
        row.append(createCell('username', item.name));

        if (type !== 'generation') {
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

function displayTop3(top3) {
    const top3HTML = [1, 0, 2].map((i, index) => {
        const user = top3[i];
        if (!user || user.session === 0) return `<div class="top3-frame"></div>`;

        return `
            <div class="top3-frame" ${i === 0 ? 'style="z-index:2"' : ''}>
                <div class="avatar-wrapper">
                    <div class="avatar-accessories">
                        <img src="/assets/img/leaderboard-accessories/crown.png" class="crown ${i !== 0 ?'d-none' : ''}" alt="">
                        <img src="/assets/img/leaderboard-accessories/medal-${i + 1}.png" class="leader-medal" alt="">
                    </div>
                    <img src="/assets/img/${user.avatar_img}" class="rounded-circle" style="width: 100%; height: 100%; object-fit: cover;">
                    <img id="frameOverlay"
                        src="/assets/img/${user.frame_img}"
                        class="position-absolute top-0 start-0 ${user.frame_img ? '' : 'd-none'}"
                        style="width: 100%; height: 100%; pointer-events: none;">
                </div>
                <p class="mb-1 name"><span>${user.name}</span><br></p>
                <span class="tooltip" style="z-index: 3;">Rank ${i + 1}: <br>${user.name}</span>
            </div>
        `;
    }).join("");

    $('.top3-container').html(top3HTML);
}

function displayUserRank(rank, data, type) {
    console.log(data);
    $("#user-rank b").text(rank);
    $("#user-step b").text(data.steps || 0);
    $("#user-time b").text(data.time_total || 0);
    $("#user-practice b").text(data.session || 0);
    $("#user-point b").text(
        type !== "generation" ? data.xp_point : data.star);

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
