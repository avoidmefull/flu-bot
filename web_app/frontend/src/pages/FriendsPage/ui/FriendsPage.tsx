import { FC, useEffect, useState } from "react";
import { classNames } from "shared/lib/classNames/classNames";
import cls from "./FriendsPage.module.scss";
import { Button } from "shared/ui/Button/Button";
import Lottie from "lottie-react";
import happyFace from "shared/assets/lottieJsons/happyFace.json";
import { Navbar } from "widgets/Navbar";
import CurrencyIcon from "shared/assets/icons/currencyIcon.svg";
import { getServerResponse } from "./fetch";
import FriendIcon from "shared/assets/icons/gameIcon.svg";
import { DownModalWindow } from "widgets/DownModalWindow";
import { PageLoader } from "pages/PageLoader"; // Import your loader component

interface Friend {
    name: string;
    currency: number;
    referals: number;
    img: string;
}

interface ServerResponse {
    totalRewards: number;
    referrals: Friend[];
    referralsCount: number;
}

interface FriendsPageProps {
    className?: string;
}

const FriendsPage: FC<FriendsPageProps> = ({ className }) => {
    const [data, setData] = useState<ServerResponse | null>(null);
    const [loading, setLoading] = useState(true); // Add loading state
    const [isModalOpen, setIsModalOpen] = useState(false);

    const handleInviteClick = () => {
        setIsModalOpen(true);
    };

    const handleCloseModal = () => {
        setIsModalOpen(false);
    };

    useEffect(() => {
        const fetchData = async () => {
            try {
                const response = await getServerResponse();
                setData(response);
            } catch (error) {
                console.error("Error fetching data", error);
            } finally {
                setLoading(false); 
            }
        };

        fetchData();
    }, []);

    if (loading) {
        return <PageLoader className={cls.PageLoader}/>; 
    }

    if (!data) {
        return <div>Error loading data</div>; 
    }

    return (
        <div className={classNames(cls.FriendsPage, {}, [className])}>
            {isModalOpen && (
                <div className={cls.Overlay} onClick={handleCloseModal}></div>
            )}
            {data.referrals.length === 0 ? (
                <div className={cls.Content}>
                    <Lottie
                        animationData={happyFace}
                        className={cls.AnimatedEmoji}
                    ></Lottie>
                    <h1 className={cls.Title}>Invite friends. Earn points</h1>
                    <h2 className={cls.Subtitle}>How it works</h2>
                    <div className={cls.List}>
                        <div className={cls.ListBlock}>
                            <div className={cls.Point}></div>
                            <div className={cls.ListItem}>
                                <strong>Share your invitation link</strong>
                                <span>Get a 🍪 play pass for each friend</span>
                            </div>
                        </div>
                        <div className={cls.ListBlock}>
                            <div className={cls.Point}></div>
                            <div className={cls.ListItem}>
                                <strong>Your friends join "name"</strong>
                                <span>And start farming points</span>
                            </div>
                        </div>
                        <div className={cls.ListBlock}>
                            <div className={cls.Point}></div>
                            <div className={cls.ListItem}>
                                <strong>Score 10% from buddies</strong>
                                <span>
                                    Plus an extra 2.5% from their referrals
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            ) : (
                <div className={cls.ReferralContent}>
                    <Lottie
                        animationData={happyFace}
                        className={cls.AnimatedEmojiReferals}
                    ></Lottie>
                    <h1 className={cls.ReferalTitle}>Invite Friends</h1>
                    <div className={cls.RewardsBox}>
                        <span className={cls.RewardsCurrency}>
                            <CurrencyIcon className={cls.currencyIcon} />
                            {data.totalRewards}
                        </span>
                        <Button className={cls.ClaimButton}>Claim</Button>
                    </div>
                    <p>Score 10% from buddies + 2.5% from their referrals</p>
                    <p>Get a 🍪 play pass for each fren.</p>

                    <h2 className={cls.ReferralCount}>
                        {data.referralsCount} friend
                        {data.referralsCount > 1 && "s"}
                    </h2>
                    {data.referrals.map((referral, index) => (
                        <div key={index} className={cls.ReferralItem}>
                            <img
                                src={referral.img}
                                alt={referral.name}
                                className={cls.ReferralImage}
                            />
                            <div className={cls.NameAndReferalsContainer}>
                                <span className={cls.ReferralName}>
                                    {referral.name}
                                </span>
                                <span className={cls.ReferralCount}>
                                    {" "}
                                    <FriendIcon
                                        className={cls.FriendIcon}
                                    />{" "}
                                    {referral.referals}
                                </span>
                            </div>
                            <span className={cls.ReferralCurrency}>
                                {referral.currency} FL
                            </span>
                        </div>
                    ))}
                </div>
            )}
            <div className={cls.ButtonContainer}>
                <Button
                    onClick={handleInviteClick}
                    className={cls.InviteFriendsButton}
                >
                    Invite a friend
                </Button>
            </div>
            <Navbar className={cls.NavbarPlaceholder}></Navbar>
            <DownModalWindow
                className={cls.DownModalWindow}
                isOpen={isModalOpen}
                onClose={handleCloseModal}
            />
        </div>
    );
};

export default FriendsPage;
