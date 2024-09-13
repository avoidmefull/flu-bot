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
                <div className={cls.rotateYourPhone}></div>
                <span className={cls.ErrorText}>Please rotate your device</span>
            </div>
        </div>
    );
};
