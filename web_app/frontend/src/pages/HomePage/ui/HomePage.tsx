import { FC, useEffect, useState, useCallback, useMemo } from "react";
import { classNames } from "shared/lib/classNames/classNames";
import { BirdsBackground } from "widgets/BirdsBackground";
import cls from "./HomePage.module.scss";
import { Button, ThemeButton } from "shared/ui/Button/Button";
import gameBackground from "shared/assets/imgs/gameBackground.png";
import Bird from "shared/assets/imgs/bird.png";
import birdWingsUpImageSrc from "shared/assets/gameImgs/birdWingsUp.png";
import birdWingsDownImageSrc from "shared/assets/gameImgs/birdWingsDown.png";
import CurrencyIcon from "shared/assets/icons/currencyIcon.svg";
import { Navbar } from "widgets/Navbar";
import { useNavigate } from "react-router-dom";
import {
    authenticateUser,
    claimFarming,
    dailyReward as dailyRewardFetch,
    getUserBalance,
    startFarming,
} from "./fetch";
import { PageLoader } from "pages/PageLoader";
import { useSelector, useDispatch } from "react-redux";
import { userActions } from "entities/User/model/slice/userSlice";
import { getUserToken } from "entities/User/model/selectors/getUserToken/getUserToken";
import {
    DailyReward as DailyRewardTypes,
    Farming,
    UserBalance,
    UserBaseParametrs,
} from "entities/User/model/types/userSchema";
import { DailyReward } from "widgets/DailyReward";
import { useNotification } from "app/providers/NotificationProvider/index";

interface HomePageProps {
    className?: string;
}

export const HomePage: FC<HomePageProps> = ({ className }) => {
    const navigate = useNavigate();
    const dispatch = useDispatch();
    const [loading, setLoading] = useState(true);
    const [dailyRewardFetched, setDailyRewardFetched] = useState(false);
    const [buttonState, setButtonState] = useState<
        "StartFarming" | "Farming" | "Claim"
    >("StartFarming");
    const [timeLeft, setTimeLeft] = useState<number | null>(null);
    const [farmedCoins, setFarmedCoins] = useState<number>(0);
    const [currentBirdImage, setCurrentBirdImage] =
        useState<string>(birdWingsUpImageSrc);
    const { addNotification } = useNotification();
    const [imageLoaded, setImageLoaded] = useState(false);

    const userToken = useSelector(getUserToken);
    const user = useSelector((state: any) => state.user.user);
    const dailyReward = useSelector(
        (state: any) => state.user.user.dailyReward
    );

    const handlePlayClick = () => {
        navigate("/game");
        window.location.reload();
    };

    useEffect(() => {
        const fetchData = async () => {
            try {
                if (!userToken) {
                    const tg = window.Telegram.WebApp;

                    const initData =
                        tg.initData ||
                        "query_id=AAHhx9seAAAAAOHH2x4MUc8y&user=%7B%22id%22%3A517720033%2C%22first_name%22%3A%22Vadim%22%2C%22last_name%22%3A%22%22%2C%22username%22%3A%22freddieka%22%2C%22language_code%22%3A%22ru%22%2C%22allows_write_to_pm%22%3Atrue%7D&auth_date=1725893701&hash=164514de643495f2411cdfd8b508382b8eb6a1e6d071ab503f4bd7d78e0adb01";

                    if (initData) {
                        const userResponse = await authenticateUser(initData);
                        const userData: UserBaseParametrs = {
                            token: userResponse.token,
                            username: userResponse.user.username,
                            avatar: userResponse.user.avatar,
                        };

                        localStorage.setItem("userToken", userResponse.token);

                        dispatch(userActions.setUserBaseParametrs(userData));
                    }
                }
            } catch (error) {
                console.error("Failed to authenticate user: ", error);
            }
        };

        fetchData();
    }, [dispatch, userToken]);

    useEffect(() => {
        const fetchDailyReward = async () => {
            if (userToken) {
                try {
                    const dailyRewardResponse = await dailyRewardFetch(
                        userToken
                    );
                    const dailyRewardData: DailyRewardTypes = {
                        daysInRow: dailyRewardResponse.days_in_row,
                        reward: {
                            points: dailyRewardResponse.reward.points,
                            tickets: dailyRewardResponse.reward.tickets,
                        },
                    };

                    dispatch(userActions.setDailyReward(dailyRewardData));
                    console.log(dailyReward);

                    setDailyRewardFetched(true);
                } catch (error) {
                    console.error("Failed to fetch daily reward: ", error);
                    setDailyRewardFetched(true);
                }
            }
        };

        if (userToken) {
            fetchDailyReward();
        }
    }, [userToken, dispatch]);

    useEffect(() => {
        const getBalance = async () => {
            try {
                if (userToken) {
                    const response = await getUserBalance(userToken);
                    console.log("User balance:", response);

                    if (
                        response &&
                        response.balance !== undefined &&
                        response.tickets !== undefined
                    ) {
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
                                      startTime:
                                          response.farming.start_time || 0,
                                  }
                                : null,
                        };

                        dispatch(userActions.setUserBalance(balanceData));

                        if (balanceData.farming) {
                            const currentTime = balanceData.timestamp;
                            if (currentTime >= balanceData.farming.endTime) {
                                setButtonState("Claim");
                            } else {
                                setButtonState("Farming");
                                setTimeLeft(
                                    balanceData.farming.endTime - currentTime
                                );
                                setFarmedCoins(
                                    calculateFarmedCoins(
                                        balanceData.farming,
                                        currentTime
                                    )
                                );
                            }
                        } else {
                            setButtonState("StartFarming");
                        }
                    } else {
                        console.error("Invalid response format:", response);
                    }
                }
            } catch (error) {
                console.error("Failed to get user balance: ", error);
            } finally {
                setLoading(false);
            }
        };

        if (dailyRewardFetched && userToken) {
            getBalance();
        }
    }, [userToken, dailyRewardFetched, dispatch]);

    useEffect(() => {
        let interval: NodeJS.Timeout | null = null;

        if (buttonState === "Farming" && timeLeft !== null) {
            interval = setInterval(() => {
                setTimeLeft((prev) => {
                    if (prev !== null && prev > 0) {
                        return prev - 1;
                    } else {
                        clearInterval(interval!);
                        setButtonState("Claim");
                        return 0;
                    }
                });

                setFarmedCoins((prev) => {
                    const newCoins =
                        prev + (user.userBalance.farming?.earningsRate || 0);
                    const maxCoins = calculateTotalEarnings(
                        user.userBalance.farming!
                    );

                    if (newCoins >= maxCoins) {
                        clearInterval(interval!);
                        setButtonState("Claim");
                        return maxCoins;
                    }

                    return newCoins;
                });
            }, 1000);
        }

        return () => {
            if (interval) clearInterval(interval);
        };
    }, [buttonState, timeLeft, user.userBalance.farming]);

    useEffect(() => {
        const interval = setInterval(() => {
            setCurrentBirdImage((prevImage) =>
                prevImage === birdWingsUpImageSrc
                    ? birdWingsDownImageSrc
                    : birdWingsUpImageSrc
            );
        }, 300);

        return () => clearInterval(interval);
    }, []);

    const calculateFarmedCoins = useCallback(
        (farming: Farming, currentTime: number): number => {
            const elapsedTime = Math.max(0, currentTime - farming.startTime);
            return farming.earningsRate * elapsedTime;
        },
        []
    );

    const handleFarmClick = async () => {
        try {
            if (buttonState === "StartFarming") {
                const farmingData = await startFarming(userToken);

                if (farmingData && farmingData.farming) {
                    const updatedFarmingData: Farming = {
                        earnings: farmingData.farming.earnings || 0,
                        earningsRate: farmingData.farming.earnings_rate || 0,
                        endTime: farmingData.farming.end_time || 0,
                        startTime: farmingData.farming.start_time || 0,
                    };

                    dispatch(userActions.setFarming(updatedFarmingData));
                    setButtonState("Farming");

                    const currentTime = Math.ceil(Date.now() / 1000);
                    const calculatedTimeLeft =
                        updatedFarmingData.endTime - currentTime;
                    setTimeLeft(calculatedTimeLeft);

                    setFarmedCoins(0);

                    setFarmedCoins(
                        calculateFarmedCoins(updatedFarmingData, currentTime)
                    );
                }
            } else if (buttonState === "Claim") {
                const claimData = await claimFarming(userToken);

                if (claimData && claimData.earnings !== undefined) {
                    const newBalance =
                        user.userBalance.balance + claimData.earnings;

                    dispatch(
                        userActions.setUserBalance({
                            ...user.userBalance,
                            balance: newBalance,
                        })
                    );
                    setButtonState("StartFarming");

                    addNotification(
                        `You got +${claimData.earnings} Flu Points!`,
                        "success"
                    );
                }
            }
        } catch (error) {
            console.error("Failed to process farm click:", error);
        }
    };

    const addingCommaToBalance = useCallback((balance: number): string => {
        const flooredBalance = Math.floor(balance);
        const balanceStr = flooredBalance.toString();

        const reversedBalanceArr = balanceStr.split("").reverse();
        const resultArr = [];

        for (let i = 0; i < reversedBalanceArr.length; i++) {
            resultArr.push(reversedBalanceArr[i]);
            if ((i + 1) % 3 === 0 && i + 1 !== reversedBalanceArr.length) {
                resultArr.push(",");
            }
        }

        return resultArr.reverse().join("");
    }, []);

    const formatTimeLeft = useCallback((seconds: number): string => {
        const hours = Math.floor(seconds / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);
        return `${hours}h ${minutes}m`;
    }, []);

    const calculateTotalEarnings = useCallback((farming: Farming): number => {
        const totalTime = farming.endTime - farming.startTime;
        return farming.earningsRate * totalTime;
    }, []);

    const handleImageLoad = () => {
        setImageLoaded(true);
    };

    if (loading) {
        return <PageLoader className={cls.PageLoader} />;
    }

    if (dailyReward.daysInRow) {
        return <DailyReward />;
    }

    return (
        <div className={classNames(cls.HomePage, {}, [className])}>
            <div className={cls.ContentWrapper}>
                <div className={cls.Content}>
                    <div className={cls.ProfileSection}>
                        <img
                            src={user.userBaseParametrs.avatar}
                            alt="Profile"
                            className={`${cls.ProfilePicture} ${
                                imageLoaded ? cls.visible : ""
                            }`}
                            onLoad={handleImageLoad}
                        />
                        <h2 className={cls.Username}>
                            {user.userBaseParametrs.username}
                        </h2>
                        <h1 className={cls.Balance}>
                            <CurrencyIcon className={cls.BalanceIcon} />{" "}
                            {addingCommaToBalance(user.userBalance.balance)}
                        </h1>
                    </div>
                    <div className={cls.GameSection}>
                        <div className={cls.GameCard}>
                            <img
                                src={gameBackground}
                                alt="Game Background"
                                loading="lazy"
                                className={cls.GameBackground}
                            />
                            <div className={cls.GameInfo}>
                                <img
                                    src={Bird}
                                    alt="Game Icon"
                                    className={cls.GameIcon}
                                />
                                <h3 className={cls.GameTitle}>Flappy game</h3>
                                <p className={cls.GamePoints}>
                                    🍪{user.userBalance.tickets}
                                </p>
                            </div>
                            <Button
                                className={cls.PlayButton}
                                theme={ThemeButton.TASK}
                                onClick={handlePlayClick}
                                disabled={user.userBalance.tickets === 0}
                            >
                                Play
                            </Button>
                        </div>
                    </div>
                </div>
            </div>

            <BirdsBackground className={cls.BirdsBackground} />

            <div className={cls.ButtonContainer}>
                <Button
                    className={cls[buttonState]}
                    onClick={
                        buttonState !== "Farming" ? handleFarmClick : undefined
                    }
                >
                    {buttonState === "StartFarming" && "Start farming"}
                    {buttonState === "Farming" && user.userBalance.farming && (
                        <>
                            <div className={cls.FarmingContent}>
                                <div className={cls.FarmingContainer}>
                                    <img
                                        src={currentBirdImage}
                                        alt="bird"
                                        className={cls.Bird}
                                    />
                                    <CurrencyIcon className={cls.BalanceIcon} />
                                    <span>{farmedCoins.toFixed(3)}</span>
                                </div>
                            </div>
                            <span className={cls.TimeLeft}>
                                {formatTimeLeft(timeLeft || 0)}
                            </span>
                        </>
                    )}
                    {buttonState === "Claim" && (
                        <>
                            Claim <CurrencyIcon className={cls.BalanceIcon} />
                            {calculateTotalEarnings(
                                user.userBalance.farming
                            ).toFixed(3)}
                        </>
                    )}
                </Button>
            </div>
            <Navbar className={cls.NavbarPlaceholder}></Navbar>
        </div>
    );
};

export default HomePage;
