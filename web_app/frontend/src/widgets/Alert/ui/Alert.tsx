import { useState, useRef, forwardRef, useImperativeHandle } from "react";
import { classNames } from "shared/lib/classNames/classNames";
import cls from "./Alert.module.scss";
import DoneIcon from "shared/assets/icons/doneIcon.svg";
import CrossIcon from "shared/assets/icons/crossIcon.svg";

interface AlertProps {
    className?: string;
    duration?: number;
    type?: "success" | "error";
}

interface Notification {
    id: number;
    message: string;
    type: "success" | "error";
}

export const Alert = forwardRef(
    ({ className, duration = 3000 }: AlertProps, ref) => {
        const [visible, setVisible] = useState(false);
        const [activeNotification, setActiveNotification] =
            useState<Notification | null>(null);
        const queueRef = useRef<Notification[]>([]);

        useImperativeHandle(ref, () => ({
            addNotificationToQueue(
                message: string,
                type: "success" | "error" = "success"
            ) {
                const newNotification = {
                    id: Date.now(),
                    message,
                    type,
                };
                queueRef.current.push(newNotification);

                if (!visible) {
                    showNextNotification();
                }
            },
        }));

        const showNextNotification = () => {
            if (queueRef.current.length > 0) {
                const nextNotification = queueRef.current.shift();
                setActiveNotification(nextNotification);
                setVisible(true);

                setTimeout(() => {
                    setVisible(false);
                    setTimeout(() => {
                        setActiveNotification(null);
                        showNextNotification();
                    }, 300);
                }, duration);
            }
        };

        return (
            <div
                className={classNames(cls.NotificationContainer, {}, [
                    className,
                ])}
            >
                {activeNotification && (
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
                            {activeNotification.type === "success" ? (
                                <DoneIcon className={cls.CheckIcon} />
                            ) : (
                                <CrossIcon className={cls.ErrorIcon} />
                            )}
                        </span>
                        <span className={cls.AlertText}>
                            {activeNotification.message}
                        </span>
                    </div>
                )}
            </div>
        );
    }
);
