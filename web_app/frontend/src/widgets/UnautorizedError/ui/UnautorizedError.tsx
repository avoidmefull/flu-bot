import { classNames } from "shared/lib/classNames/classNames";
import { Button, ThemeButton } from "shared/ui/Button/Button";
import cls from "./UnautorizedError.module.scss";
import ReloadSvg from "shared/assets/icons/reloadIcon.svg";

interface UnautorizedErrorProps {
    className?: string;
}

export const UnautorizedError = (props: UnautorizedErrorProps) => {
    const { className } = props;

    const reloadPage = () => {
        window.location.href = "/";
    };

    return (
        <div className={classNames(cls.UnautorizedError, {}, [className])}>
            <div className={cls.TextWrapper}>
                <span className={cls.ErrorText}>
                    Sorry, something went wrong
                </span>
                <Button
                    className={cls.ReloadButton}
                    onClick={reloadPage}
                    theme={ThemeButton.RELOAD}
                >
                    <ReloadSvg />
                </Button>
            </div>
        </div>
    );
};
