<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weterynarz</title>
    <link rel="stylesheet" href="weterynarz.css">
</head>
<body>
    <section class="baner">
        <h1>GABINET WETERYNARYJNY</h1>
    </section>

    <section class="lewy">
        <h2>PSY</h2>
        <h2>KOTY</h2>
    </section>

    <section class="srodkowy" aria-label="Szczegółowa informacja o zwierzętach">
        <h2>SZCZEGÓŁOWA INFORMACJA O ZWIERZĘTACH</h2>
    </section>

    <section class="prawy">
        <h2>WETERYNARZ</h2>
        <a href="logo.jpg">
            <img src="logo-mini.jpg" alt="Logo gabinetu weterynaryjnego">
        </a>
        <p>Krzysztof Nowakowski, lekarz weterynarii</p>

        <h2>GODZINY PRZYJĘĆ</h2>
        <table>
            <tr>
                <td>Poniedziałek</td>
                <td>15:00 - 19:00</td>
            </tr>
            <tr>
                <td>Wtorek</td>
                <td>15:00 - 19:00</td>
            </tr>
        </table>
    </section>

    <script>
        const panelSrodkowy = document.querySelector(".srodkowy");
        let klikczerwone = 0;

        panelSrodkowy.addEventListener("click", function () {
            if (!panelSrodkowy.classList.contains("zaznaczony")) {
                panelSrodkowy.classList.add("zaznaczony");
                klikczerwone = 0;
                return;
            }

            klikczerwone += 1;
            if (klikczerwone === 2) {
                panelSrodkowy.classList.remove("zaznaczony");
                klikczerwone = 0;
            }
        });
    </script>
</body>
</html>
