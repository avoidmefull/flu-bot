import { useTranslation } from "react-i18next";

const GamePage = () => {
    const {t} = useTranslation()

    return <div>
        {t("О сайте страница")}
    </div>
}

export default GamePage;