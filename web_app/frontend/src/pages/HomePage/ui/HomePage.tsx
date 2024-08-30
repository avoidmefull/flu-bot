import { FC, useEffect, useState } from "react";
import { classNames } from "shared/lib/classNames/classNames";
import { BirdsBackground } from "widgets/BirdsBackground";
import cls from "./HomePage.module.scss";
import { Button, ThemeButton } from "shared/ui/Button/Button";
import ProfilePicture from "shared/assets/imgs/testAvatar.jpg";
import gameBackground from "shared/assets/imgs/gameBackground.png";
import Bird from "shared/assets/imgs/bird.png";
import CurrencyIcon from "shared/assets/icons/currencyIcon.svg";
import { Navbar } from "widgets/Navbar";
import { useNavigate } from "react-router-dom";
import { authenticateUser } from "./fetch";

interface HomePageProps {
    className?: string;
}

export const HomePage: FC<HomePageProps> = ({ className }) => {
    const navigate = useNavigate();
    const [user, setUser] = useState(null);
    const [initData, setInitData] = useState(null);

    const handlePlayClick = () => {
        navigate("/game");
    };

    useEffect(() => {
        const tg = window.Telegram.WebApp;
        // Mock initialization data for demonstration
        const initDataMock =
            "query_id=AAG2L1o8AAAAALYvWjx6ahAH&user=%7B%22id%22%3A1012543414%2C%22first_name%22%3A%22Kirill%22%2C%22last_name%22%3A%22Emhm%22%2C%22username%22%3A%22anadem%22%2C%22language_code%22%3A%22ru%22%2C%22allows_write_to_pm%22%3Atrue%7D&auth_date=1724763178&hash=f38b26595104b4fcbacdda6d54d162e4e366683f980c14dac59d36d1960942b7";

        setInitData(initDataMock); ////tg.initData

        if (initData) {
            authenticateUser(initData)
                .then((data) => setUser(data.user))
                .catch((error) =>
                    console.error("Failed to authenticate user:", error)
                );
        }
    }, [initData]);

    return (
        <div className={classNames(cls.HomePage, {}, [className])}>
            <div className={cls.Content}>
                <BirdsBackground className={cls.BirdsBackground} />
                <div className={cls.ProfileSection}>
                    <img
                        src={ProfilePicture}
                        alt="Profile"
                        className={cls.ProfilePicture}
                    />
                    <h2 className={cls.Username}>freddieka</h2>
                    <h1 className={cls.Balance}>
                        <CurrencyIcon className={cls.BalanceIcon} /> 1,370
                    </h1>
                </div>
                <div className={cls.GameSection}>
                    <div className={cls.GameCard}>
                        <img
                            src={gameBackground}
                            alt="Game Background"
                            className={cls.GameBackground}
                        />
                        <div className={cls.GameInfo}>
                            <img
                                src={Bird}
                                alt="Game Icon"
                                className={cls.GameIcon}
                            />
                            <h3 className={cls.GameTitle}>Flappy game</h3>
                            <p className={cls.GamePoints}>🍪35</p>
                        </div>
                        <Button
                            className={cls.PlayButton}
                            theme={ThemeButton.TASK}
                            onClick={handlePlayClick}
                        >
                            Play
                        </Button>
                    </div>
                </div>
            </div>
            <div className={cls.ButtonContainer}>
                <Button className={cls.StartFarming}>Start farming</Button>
            </div>
            <Navbar className={cls.NavbarPlaceholder}></Navbar>
        </div>
    );
};

export default HomePage;
