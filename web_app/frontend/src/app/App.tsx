import "./styles/index.scss";
import { Suspense } from "react";
import { useTheme } from "./providers/ThemeProviders/index";
import { classNames } from "shared/lib/classNames/classNames";
import { AppRouter } from "./providers/router";
import { Navbar } from "widgets/Navbar";

export const App = () => {
    const { theme, toggleTheme } = useTheme();

    return (
        <div className={classNames("app", {}, [theme])}>
            <Suspense fallback="">
                <div className="content-page">
                    <AppRouter />
                    <Navbar/>
                </div>
            </Suspense>
        </div>
    );
};
