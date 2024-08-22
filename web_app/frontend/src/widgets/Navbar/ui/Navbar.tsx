import { useState, useEffect } from "react";
import { useLocation } from "react-router-dom";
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
    const location = useLocation();
    const [active, setActive] = useState<string>("");

    useEffect(() => {
        const currentPath = location.pathname;
        if (currentPath.startsWith("/friends")) {
            setActive("friends");
        } else if (currentPath.startsWith("/tasks")) {
            setActive("tasks");
        } else if (currentPath.startsWith("/wallet")) {
            setActive("wallet");
        } else {
            setActive("home");
        }
    }, [location.pathname]);

    return (
        <div className={classNames(cls.Navbar, {}, [className])}>
            <AppLink
                to="/"
                theme={AppLinkTheme.PRIMARY}
                className={classNames(cls["nav-item"], { [cls.active]: active === "home" })}
                onClick={() => setActive("home")}
            >
                <HomeIcon className={cls.icon} />
                <span>Home</span>
            </AppLink>
            <AppLink
                to="/friends"
                theme={AppLinkTheme.PRIMARY}
                className={classNames(cls["nav-item"], { [cls.active]: active === "friends" })}
                onClick={() => setActive("friends")}
            >
                <GameIcon className={cls.icon} />
                <span>Friends</span>
            </AppLink>
            <AppLink
                to="/tasks"
                theme={AppLinkTheme.PRIMARY}
                className={classNames(cls["nav-item"], { [cls.active]: active === "tasks" })}
                onClick={() => setActive("tasks")}
            >
                <TaskIcon className={cls.icon} />
                <span>Tasks</span>
            </AppLink>
            <AppLink
                to="/wallet"
                theme={AppLinkTheme.PRIMARY}
                className={classNames(cls["nav-item"], { [cls.active]: active === "wallet" })}
                onClick={() => setActive("wallet")}
            >
                <CoinIcon className={cls.icon} />
                <span>Wallet</span>
            </AppLink>
        </div>
    );
};
