import { render } from "react-dom";
import { BrowserRouter } from "react-router-dom";
import { App } from "./app/App";
import { ThemeProvider } from "./app/providers/ThemeProviders/ui/ThemeProvider";
import "./app/styles/index.scss";
import { StoreProvider } from "app/providers/StoreProvider";
import { NotificationProvider } from "./app/providers/NotificationProvider/index";

render(
    <StoreProvider>
        <BrowserRouter>
            <NotificationProvider>
                <ThemeProvider>
                    <App />
                </ThemeProvider>
            </NotificationProvider>
        </BrowserRouter>
    </StoreProvider>,
    document.querySelector(".root")
);
