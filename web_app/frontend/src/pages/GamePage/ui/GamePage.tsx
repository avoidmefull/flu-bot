import { FC } from "react";
import { classNames } from "shared/lib/classNames/classNames";
import cls from "./GamePage.module.scss";
import { Game } from "entities/Game";

interface GamePageProps {
    className?: string;
}

const GamePage: FC<GamePageProps> = ({ className }) => {
    window.Telegram.WebApp.BackButton.show();

    window.Telegram.WebApp.BackButton.onClick(() => {
        window.Telegram.WebApp.BackButton.hide();
        window.history.back();
    });

    return (
        <div className={classNames(cls.GamePage, {}, [className])}>
            <Game />{" "}
        </div>
    );
};

export default GamePage;
