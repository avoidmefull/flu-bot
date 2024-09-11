import "./styles/index.scss";
import { Suspense, useEffect, useState } from "react";
import { useTheme } from "./providers/ThemeProviders/index";
import { classNames } from "shared/lib/classNames/classNames";
import { AppRouter } from "./providers/router";
import { ScreenOrientationError } from "widgets/ScreenOrientationError";

export const App = () => {
    const { theme, toggleTheme } = useTheme();
    const [isPortrait, setIsPortrait] = useState(true);

    window.Telegram.WebApp.setHeaderColor("bg_color", "#000000");

    useEffect(() => {
        const handleOrientationChange = () => {
            const viewportHeight = window.innerHeight;
            const viewportWidth = window.innerWidth;

            if (viewportWidth > viewportHeight) {
                setIsPortrait(false);
            } else {
                setIsPortrait(true);
            }
        };

        window.addEventListener("resize", handleOrientationChange);
        handleOrientationChange();
        return () =>
            window.removeEventListener("resize", handleOrientationChange);
    }, []);

    if (!isPortrait) {
        return <ScreenOrientationError />;
    }

    return (
        <div className={classNames("app", {}, [theme])}>
            <Suspense fallback="">
                <div className="content-page">
                    <AppRouter />
                </div>
            </Suspense>
        </div>
    );
};
