import {
    progressTarget,
    socialSubscription,
} from "entities/User/model/types/userSchema";
import React, { useCallback } from "react";
import { classNames } from "shared/lib/classNames/classNames";
import { Button, ThemeButton } from "shared/ui/Button/Button";
import cls from "./Task.module.scss";
import { Loader } from "shared/ui/Loader";
import DoneIcon from "shared/assets/icons/doneIcon.svg";

interface TaskProps {
    title: string;
    points: number;
    buttonText: string;
    iconUrl: string;
    onClick: () => void;
    isDisabled?: boolean;
    progressTarget?: progressTarget | null;
    isClaimButton?: boolean;
    isInitialStarted?: boolean;
    isFinished?: boolean;
    socialSubscription?: socialSubscription;
}

export const Task: React.FC<TaskProps> = ({
    title,
    points,
    buttonText,
    iconUrl,
    onClick,
    isDisabled = false,
    progressTarget,
    isClaimButton = false,
    isInitialStarted = false,
    isFinished = false,
    socialSubscription,
}) => {
    const addingCommaToNumber = useCallback((balance: number): string => {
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

    const openLink = (): void => {
        if (socialSubscription) {
            const tg = window.Telegram.WebApp;
            if (socialSubscription.openInTelegram === true) {
                tg.openTelegramLink(socialSubscription.url);
            } else {
                tg.openLink(socialSubscription.url);
            }
        }
    };

    return (
        <div className={cls.Task}>
            <div className={cls.Icon}>
                <img src={iconUrl} alt={`${title} icon`} />
            </div>
            <div className={cls.Content}>
                <h3 onClick={openLink}>{title}</h3>
                {progressTarget ? (
                    <p>
                        {addingCommaToNumber(progressTarget.progress)}/
                        {addingCommaToNumber(progressTarget.target)} | +
                        {addingCommaToNumber(points)} FL
                    </p>
                ) : (
                    <p>+{addingCommaToNumber(points)} FL</p>
                )}
            </div>
            <Button
                className={classNames(cls.TaskButton, {
                    [cls.ClaimButton]: isClaimButton,
                    [cls.Disabled]: isDisabled,
                })}
                theme={ThemeButton.TASK}
                onClick={isDisabled ? undefined : onClick}
                disabled={isDisabled}
            >
                {isFinished ? (
                    <DoneIcon className={cls.DoneIcon} />
                ) : isInitialStarted ? (
                    <Loader className={cls.Loader} isThin />
                ) : (
                    buttonText
                )}
            </Button>
        </div>
    );
};
