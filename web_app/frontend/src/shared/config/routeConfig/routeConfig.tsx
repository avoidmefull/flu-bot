import { RouteProps } from "react-router-dom";
import { HomePage } from "pages/HomePage";
import { GamePage } from "pages/GamePage";
import { NotFoundPage } from "pages/NotFoundPage";
import { WalletPage } from "pages/WalletPage";

export enum AppRoutes {
    HOME = "home",
    FRIENDS = "friends",
    GAME = "game",
    TASK = "task",
    WALLET = "wallet",
    NOT_FOUND = "not_found",
}

export const RoutePath: Record<AppRoutes, string> = {
    [AppRoutes.HOME]: "/",
    [AppRoutes.GAME]: "/game",
    [AppRoutes.FRIENDS]: "/friends",
    [AppRoutes.TASK]: "/task",
    [AppRoutes.WALLET]: "/wallet",
    [AppRoutes.NOT_FOUND]: '*',
};

export const routeConfig: Record<AppRoutes, RouteProps> = {
    [AppRoutes.HOME]: {
        path: RoutePath.home,
        element: <HomePage />,
    },
    [AppRoutes.FRIENDS]: {
        path: RoutePath.home,
        element: <GamePage />,
    },
    [AppRoutes.GAME]: {
        path: RoutePath.game,
        element: <GamePage />,
    },
    [AppRoutes.TASK]: {
        path: RoutePath.task,
        element: <GamePage />,
    },
    [AppRoutes.WALLET]: {
        path: RoutePath.wallet,
        element: <WalletPage />,
    },
    [AppRoutes.NOT_FOUND]: {
        path: RoutePath.not_found,
        element: <NotFoundPage />,
    },
};
