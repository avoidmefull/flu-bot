import cls from "./DailyReward.module.scss";
import Lottie from "lottie-react";
import { Button } from "shared/ui/Button/Button";
import explosionBackground from "shared/assets/lottieJsons/explosionBackground.json";
import spinningStar from "shared/assets/lottieJsons/spinningStar.json";
import CurrencyIcon from "shared/assets/icons/currencyIcon.svg";
import { useSelector, useDispatch } from "react-redux";
import { userActions } from "entities/User/model/slice/userSlice";

export interface DailyRewardProps {
    className?: string;
}

export const DailyReward = ({ className }: DailyRewardProps) => {
    const dispatch = useDispatch();
    const dailyReward = useSelector(
        (state: any) => state.user.user.dailyReward
    );

    return (
        <div className={cls.DailyReward}>
            <Lottie
                animationData={explosionBackground}
                className={cls.BackgroundAnimation}
                loop={false}
            />

            <div className={cls.CenterContent}>
                <Lottie
                    animationData={spinningStar}
                    className={cls.SpinningStarAnimation}
                />
                <h2>Your daily rewards</h2>

                <div className={cls.RewardItems}>
                    <div className={cls.RewardBox}>
                        <CurrencyIcon className={cls.RewardCurrency} />
                        <p className={cls.RewardAmount}>
                            {dailyReward.reward.points}
                        </p>
                        <p>Flu Points</p>
                    </div>
                    <div className={cls.RewardBox}>
                        <span className={cls.RewardEmoji}>🍪</span>
                        <p className={cls.RewardAmount}>
                            {dailyReward.reward.tickets}
                        </p>
                        <p>Play Pass</p>
                    </div>
                </div>
            </div>

            <p className={cls.Subtext}>
                Come back tomorrow for check-in day {dailyReward.daysInRow + 1}
            </p>
            <Button
                className={cls.ContinueButton}
                onClick={() => dispatch(userActions.setNullInDaysInRow())}
            >
                Continue
            </Button>
            <div className={cls.Footer}></div>
        </div>
    );
};
