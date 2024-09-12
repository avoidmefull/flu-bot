import { useEffect, useState } from "react";
import { classNames } from "shared/lib/classNames/classNames";
import cls from "./Alert.module.scss";
import DoneIcon from "shared/assets/icons/doneIcon.svg";
import CrossIcon from "shared/assets/icons/crossIcon.svg";

interface AlertProps {
    className?: string;
    alertText?: string;
    duration?: number;
    type?: "success" | "error"; 
}

export const Alert = ({
    className,
    alertText,
    duration = 3000,
    type = "success", 
}: AlertProps) => {
    const [visible, setVisible] = useState(false);

    useEffect(() => {
        setVisible(true);

        const timer = setTimeout(() => {
            setVisible(false);
        }, duration);

        return () => clearTimeout(timer);
    }, [duration]);

    return (
        <div
            className={classNames(
                cls.Alert,
                {
                    [cls.show]: visible,
                    [cls.hide]: !visible,
                },
                [className]
            )}
        >
            <span>
                {type === "success" ? (
                    <DoneIcon className={cls.CheckIcon} />
                ) : (
                    <CrossIcon className={cls.ErrorIcon} />
                )}
            </span>
            <span className={cls.AlertText}>{alertText}</span>
        </div>
    );
};
