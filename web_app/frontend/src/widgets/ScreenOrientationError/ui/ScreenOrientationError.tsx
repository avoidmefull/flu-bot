import { classNames } from "shared/lib/classNames/classNames";
import cls from "./ScreenOrientationError.module.scss";

interface ScreenOrientationErrorProps {
    className?: string;
}

export const ScreenOrientationError = (props: ScreenOrientationErrorProps) => {
    const { className } = props;

    return (
        <div
            className={classNames(cls.ScreenOrientationError, {}, [className])}
        >
            <div className={cls.TextWrapper}>
                <span className={cls.ErrorText}>
                    For normal operation of the application, rotate the screen
                    to vertical position
                </span>
            </div>
        </div>
    );
};
