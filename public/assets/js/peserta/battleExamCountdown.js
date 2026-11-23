function battleExamCountdown (elements, data) {
    setInterval(() => {
        const now = new Date().getTime();

        elements.each((i, element) => {
            const battleTime = new Date(data[i].battle_start).getTime();
            let diff = battleTime - now;

            if (diff > 0) {
                let days = Math.floor(diff / (1000 * 60 * 60 * 24));
                let hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                let minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                let seconds = Math.floor((diff % (1000 * 60)) / 1000);

                $(element).text(`${days}d ${hours}h ${minutes}m ${seconds}s`);
            } else {
                $(element).text("Battle Started!");
            }
        });
    }, 100);
}