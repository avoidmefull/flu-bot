import { RouteProps } from "react-router-dom";
import { HomePage } from "pages/HomePage";
import { GamePage } from "pages/GamePage";
import { NotFoundPage } from "pages/NotFoundPage";
import { WalletPage } from "pages/WalletPage";
import { FriendsPage } from "pages/FriendsPage";
import { TasksPage } from "pages/TasksPage";

export enum AppRoutes {
    HOME = "home",
    FRIENDS = "friends",
    GAME = "game",
    TASKS = "tasks",
    WALLET = "wallet",
    NOT_FOUND = "not_found",
}

export const RoutePath: Record<AppRoutes, string> = {
    [AppRoutes.HOME]: "/",
    [AppRoutes.GAME]: "/game",
    [AppRoutes.FRIENDS]: "/friends",
    [AppRoutes.TASKS]: "/tasks",
    [AppRoutes.WALLET]: "/wallet",
    [AppRoutes.NOT_FOUND]: '*',
};

export const routeConfig: Record<AppRoutes, RouteProps> = {
    [AppRoutes.HOME]: {
        path: RoutePath.home,
        element: <HomePage />,
    },
    [AppRoutes.FRIENDS]: {
        path: RoutePath.friends,
        element: <FriendsPage />,
    },
    [AppRoutes.GAME]: {
        path: RoutePath.game,
        element: <GamePage />,
    },
    [AppRoutes.TASKS]: {
        path: RoutePath.tasks,
        element: <TasksPage />,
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
