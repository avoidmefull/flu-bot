import { FC, useEffect, useState } from "react";
import { classNames } from "shared/lib/classNames/classNames";
import cls from "./GamePage.module.scss";
import { Game } from "entities/Game";
import { GameSchema } from "entities/User/model/types/userSchema";
import { startGameFetch } from "./fetch";
import { useDispatch, useSelector } from "react-redux";
import { PageLoader } from "pages/PageLoader";
import { getUserToken } from "entities/User/model/selectors/getUserToken/getUserToken";
import { userActions } from "entities/User/model/slice/userSlice";
import { closeModal } from "entities/Game/model/slice/gameSlice";

interface GamePageProps {
    className?: string;
}

const GamePage: FC<GamePageProps> = ({ className }) => {
    const [loading, setLoading] = useState(true);
    const dispatch = useDispatch();

    const userToken =
        useSelector(getUserToken) || localStorage.getItem("userToken");

    const gameStatus = useSelector((state: any) => state.user.user.game.status);
    const gameMessage = useSelector(
        (state: any) => state.user.user.game.message
    );

    useEffect(() => {
        dispatch(closeModal());
    }, [dispatch]);

    useEffect(() => {
        const startGame = async () => {
            if (!userToken) {
                console.error("No user token available");
                setLoading(false);
                return;
            }

            try {
                const response = await startGameFetch(userToken);
                console.log("Game started:", response);

                const gameData: GameSchema = {
                    status: response.status,
                    id: response.game.id,
                };

                dispatch(userActions.setGameParametrs(gameData));

                setLoading(false);
            } catch (error: any) {
                if (error.response) {
                    const errorGameData: GameSchema = {
                        status: error.response.data.status,
                        message: error.response.data.message,
                    };

                    dispatch(userActions.setGameParametrs(errorGameData));
                } else {
                    console.error("Unexpected error:", error);
                }
                setLoading(false);
            }
        };

        startGame();
    }, [userToken, dispatch]);

    if (loading) {
        return <PageLoader className={cls.PageLoader} />;
    }

    if (!gameStatus) {
        return (
            <div className={cls.ErrorPage}>
                <h2>Error</h2>
                <p>{gameMessage} :(</p>
            </div>
        );
    }

    return (
        <div className={classNames(cls.GamePage, {}, [className])}>
            <Game />{" "}
        </div>
    );
};

export default GamePage;
