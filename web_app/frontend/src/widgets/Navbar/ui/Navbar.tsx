import { useState } from "react";
import { classNames } from "shared/lib/classNames/classNames";
import { AppLink, AppLinkTheme } from "shared/ui/AppLink/AppLink";
import cls from "./Navbar.module.scss";
import HomeIcon from "shared/assets/icons/homeIcon.svg";
import GameIcon from "shared/assets/icons/gameIcon.svg";
import TaskIcon from "shared/assets/icons/taskIcon.svg";
import CoinIcon from "shared/assets/icons/coinIcon.svg";

interface NavbarProps {
    className?: string;
}

export const Navbar = (props: NavbarProps) => {
    const { className } = props;
    const [active, setActive] = useState<string>("home");

    const handleItemClick = (item: string) => {
        setActive(item);
    };

    return (
        <div className={classNames(cls.Navbar, {}, [className])}>
            <AppLink
                to="/"
                theme={AppLinkTheme.PRIMARY}
                className={classNames(cls["nav-item"], { [cls.active]: active === "home" })}
                onClick={() => handleItemClick("home")}
            >
                <HomeIcon className={cls.icon} />
                <span>Home</span>
            </AppLink>
            <AppLink
                to="/friends"
                theme={AppLinkTheme.PRIMARY}
                className={classNames(cls["nav-item"], { [cls.active]: active === "friends" })}
                onClick={() => handleItemClick("friends")}
            >
                <GameIcon className={cls.icon} />
                <span>Friends</span>
            </AppLink>
            <AppLink
                to="/tasks"
                theme={AppLinkTheme.PRIMARY}
                className={classNames(cls["nav-item"], { [cls.active]: active === "tasks" })}
                onClick={() => handleItemClick("tasks")}
            >
                <TaskIcon className={cls.icon} />
                <span>Tasks</span>
            </AppLink>
            <AppLink
                to="/wallet"
                theme={AppLinkTheme.PRIMARY}
                className={classNames(cls["nav-item"], { [cls.active]: active === "wallet" })}
                onClick={() => handleItemClick("wallet")}
            >
                <CoinIcon className={cls.icon} />
                <span>Wallet</span>
            </AppLink>
        </div>
    );
};