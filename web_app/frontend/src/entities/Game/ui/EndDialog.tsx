import React, { useEffect, useState } from "react";
import styles from "./EndDialog.module.scss";
import pixelBrokenHeart from "shared/assets/lottieJsons/pixelBrokenHeart.json";
import Lottie from "lottie-react";
import { getUserBalance, claimGameFetch } from "./fetch";
import { PageLoader } from "pages/PageLoader";
import { useDispatch, useSelector } from "react-redux";
import { getUserToken } from "entities/User/model/selectors/getUserToken/getUserToken";
import { userActions } from "entities/User/model/slice/userSlice";
import { UserBalance } from "entities/User/model/types/userSchema";
import { useNavigate } from "react-router-dom";

interface EndDialogProps {
    score: number;
    bestScore: number;
}

const EndDialog: React.FC<EndDialogProps> = ({ score }) => {
    const [loading, setLoading] = useState(true);
    const navigate = useNavigate();
    const dispatch = useDispatch();

    const userToken =
        useSelector(getUserToken) || localStorage.getItem("userToken");
    const gameId = useSelector((state: any) => state.user.user.game.id);
    const tickets = useSelector(
        (state: any) => state.user.user.userBalance.tickets
    );
    const downModalState = useSelector((state: any) => state.game.showModal);

    useEffect(() => {
        const fetchBalance = async () => {
            if (downModalState && userToken) {
                setLoading(true);
                const response = await getUserBalance(userToken);

                if (response) {
                    const balanceData: UserBalance = {
                        balance: response.balance,
                        tickets: response.tickets,
                        timestamp: response.timestamp,
                        farming: response.farming
                            ? {
                                  earnings: response.farming.earnings || 0,
                                  earningsRate:
                                      response.farming.earnings_rate || 0,
                                  endTime: response.farming.end_time || 0,
                                  startTime: response.farming.start_time || 0,
                              }
                            : null,
                    };

                    dispatch(userActions.setUserBalance(balanceData));
                    try {
                        claimGameFetch(userToken, gameId, score);
                    } catch (error) {
                        console.error("Error in claiming game:", error);
                    }
                }

                setLoading(false);
            }
        };

        fetchBalance();
    }, [downModalState, userToken, dispatch]);

    const handlePlayClick = async () => {
        if (tickets > 0) {
            window.location.reload();
        } else {
            navigate("/");
        }
    };

    const handleShareClick = async (url: string, text: string) => {
        const tg = window.Telegram.WebApp;
        const telegramUrl = `https://t.me/share/url?url=${encodeURIComponent(
            url
        )}&text=${encodeURIComponent(text)}`;
        tg.openTelegramLink(telegramUrl);
    };

    if (!downModalState) return null;

    return (
        <div className={styles.endDialog}>
            <div className={styles.dialogContent}>
                {loading ? (
                    <PageLoader />
                ) : (
                    <>
                        <h2>Game over!</h2>
                        <Lottie
                            animationData={pixelBrokenHeart}
                            className={styles.AnimatedEmoji}
                        />
                        <p>Wanna try again?</p>
                        <div className={styles.scoreContainer}>
                            <span>{score}</span>
                        </div>
                        <p>Rewards</p>
                        <div className={styles.buttonContainer}>
                            <button
                                onClick={() => {
                                    handleShareClick(
                                        "https://t.me/FluCryptoBot/app",
                                        `Got ${score} FL! Join me and try to top my score!`
                                    );
                                }}
                                className={styles.shareButton}
                            >
                                Share your win
                            </button>
                            <button
                                onClick={handlePlayClick}
                                className={styles.playAgainButton}
                            >
                                {tickets > 0
                                    ? `Play (${tickets} attempts left)`
                                    : "Back to main menu"}
                            </button>
                        </div>
                    </>
                )}
            </div>
        </div>
    );
};

export default EndDialog;
