import { FC, useEffect, useRef, useState } from "react";
import { classNames } from "shared/lib/classNames/classNames";
import cls from "./FriendsPage.module.scss";
import { Button } from "shared/ui/Button/Button";
import Lottie from "lottie-react";
import happyFace from "shared/assets/lottieJsons/happyFace.json";
import { Navbar } from "widgets/Navbar";
import CurrencyIcon from "shared/assets/icons/currencyIcon.svg";
import { getFriends, getFriendsBalance, claimFriendsBalance } from "./fetch";
import FriendIcon from "shared/assets/icons/gameIcon.svg";
import { DownModalWindow } from "widgets/DownModalWindow";
import { PageLoader } from "pages/PageLoader";
import { useDispatch, useSelector } from "react-redux";
import { getUserToken } from "entities/User/model/selectors/getUserToken/getUserToken";
import { userActions } from "entities/User/model/slice/userSlice";
import {
    FriendsArray,
    FriendsBalance,
} from "entities/User/model/types/userSchema";
import { useNotification } from "app/providers/NotificationProvider/index";

interface FriendsPageProps {
    className?: string;
}

const FriendsPage: FC<FriendsPageProps> = ({ className }) => {
    const [loadingFriends, setLoadingFriends] = useState(true);
    const [loadingBalance, setLoadingBalance] = useState(true);
    const [isModalOpen, setIsModalOpen] = useState(false);
    const [loadingMoreFriends, setLoadingMoreFriends] = useState(false);
    const [hasMoreFriends, setHasMoreFriends] = useState(true);
    const pageRef = useRef<HTMLDivElement>(null);
    const { addNotification } = useNotification();

    const userToken =
        useSelector(getUserToken) || localStorage.getItem("userToken");
    const dispatch = useDispatch();

    const friendsArray = useSelector(
        (state: any) => state.user.user.friends.friendsArray
    );
    const claimBalance = useSelector(
        (state: any) => state.user.user.friends.claimBalance
    );
    const referalToken = useSelector(
        (state: any) => state.user.user.friends.referralToken
    );
    const pageToken = useSelector(
        (state: any) => state.user.user.friends.nextPage
    );

    const handleInviteClick = () => {
        setIsModalOpen(true);
    };

    const handleCloseModal = () => {
        setIsModalOpen(false);
    };

    const handleClaimClick = async () => {
        if (claimBalance.claimEarnings !== 0) {
            try {
                await claimFriendsBalance(userToken);
                const updatedBalance = await getFriendsBalance(userToken);

                const balanceResponceData: FriendsBalance = {
                    claimEarnings: updatedBalance.claim_earnings,
                    friendPercent: updatedBalance.friend_percent,
                    friendOfFriendPercent:
                        updatedBalance.friend_of_friend_percent,
                };

                dispatch(userActions.setFriendsBalance(balanceResponceData));

                addNotification(
                    `You got +${Math.floor(
                        claimBalance.claimEarnings
                    )} Flu Points!`,
                    "success"
                );
            } catch (error) {
                console.error("Error claiming balance:", error);
            }
        }
    };

    const fetchFriends = async () => {
        try {
            const friendsResponse = await getFriends(userToken);
            dispatch(
                userActions.setReferalToken(friendsResponse.referral_token)
            );

            if (friendsResponse.next_page) {
                dispatch(userActions.setPageToken(friendsResponse.next_page));
            } else {
                dispatch(userActions.setPageToken(null));
                setHasMoreFriends(false);
            }

            const friendsArrayData: FriendsArray[] =
                friendsResponse.friends.map((friend: any) => ({
                    username: friend.username,
                    totalFriends: friend.total_friends,
                    balance: friend.balance,
                    avatar: friend.avatar,
                }));

            dispatch(userActions.setFriendsArray(friendsArrayData));
        } catch (error) {
            console.error("Error fetching friends data:", error);
            dispatch(userActions.setPageToken(null));
        } finally {
            setLoadingFriends(false);
        }
    };

    useEffect(() => {
        fetchFriends();
    }, [userToken, dispatch]);

    useEffect(() => {
        if (friendsArray.length > 0 && friendsArray.length <= 50) {
            const fetchBalance = async () => {
                try {
                    const balanceResponse = await getFriendsBalance(userToken);
                    const balanceResponceData: FriendsBalance = {
                        claimEarnings: balanceResponse.claim_earnings,
                        friendPercent: balanceResponse.friend_percent,
                        friendOfFriendPercent:
                            balanceResponse.friend_of_friend_percent,
                    };

                    dispatch(
                        userActions.setFriendsBalance(balanceResponceData)
                    );
                } catch (error) {
                    console.error("Error fetching balance data", error);
                } finally {
                    setLoadingBalance(false);
                }
            };

            fetchBalance();
        } else {
            setLoadingBalance(false);
        }
    }, [friendsArray, userToken, dispatch]);

    const generateReferalLink = (tgAppName: string): string => {
        const referalUrl = `https://t.me/${tgAppName}?startapp=ref_${referalToken}`;
        return referalUrl;
    };

    const loadMoreFriends = async () => {
        if (pageToken && !loadingMoreFriends && hasMoreFriends) {
            setLoadingMoreFriends(true);
            try {
                const friendsResponse = await getFriends(userToken, pageToken);
                if (friendsResponse.next_page) {
                    dispatch(
                        userActions.setPageToken(friendsResponse.next_page)
                    );
                } else {
                    setHasMoreFriends(false);
                    setLoadingMoreFriends(false);
                    dispatch(userActions.setPageToken(null));
                }
                const friendsArrayData: FriendsArray[] =
                    friendsResponse.friends.map((friend: any) => ({
                        username: friend.username,
                        totalFriends: friend.total_friends,
                        balance: friend.balance,
                        avatar: friend.avatar,
                    }));
                dispatch(userActions.appendFriendsArray(friendsArrayData));
            } catch (error) {
                console.error("Error loading more friends: ", error);
                dispatch(userActions.setPageToken(null));
            } finally {
                setLoadingMoreFriends(false);
            }
        }
    };

    const scrollHandler = () => {
        const { scrollTop, scrollHeight, clientHeight } = pageRef.current || {};
        if (
            scrollTop &&
            clientHeight &&
            scrollHeight &&
            scrollTop + clientHeight >= scrollHeight - 50
        ) {
            setLoadingMoreFriends(true);
            loadMoreFriends();
        }
    };

    useEffect(() => {
        const element = pageRef.current;
        console.log(element);
        if (element) {
            element.addEventListener("scroll", scrollHandler);
        }

        return () => {
            if (element) {
                element.removeEventListener("scroll", scrollHandler);
            }
        };
    }, [pageRef.current, loadingMoreFriends]);

    if (loadingFriends || loadingBalance) {
        return <PageLoader className={cls.PageLoader} />;
    }
    return (
        <div className={classNames(cls.FriendsPage, {}, [className])}>
            {isModalOpen && (
                <div className={cls.Overlay} onClick={handleCloseModal}></div>
            )}
            {friendsArray.length === 0 ? (
                <div className={cls.ContentWrapper}>
                    <div className={cls.Content}>
                        <Lottie
                            animationData={happyFace}
                            className={cls.AnimatedEmoji}
                        ></Lottie>
                        <h1 className={cls.Title}>
                            Invite friends. Earn points
                        </h1>
                        <h2 className={cls.Subtitle}>How it works</h2>
                        <div className={cls.List}>
                            <div className={cls.ListBlock}>
                                <div className={cls.Point}></div>
                                <div className={cls.ListItem}>
                                    <strong>Share your invitation link</strong>
                                    <span>
                                        Get a 🍪 play pass for each friend
                                    </span>
                                </div>
                            </div>
                            <div className={cls.ListBlock}>
                                <div className={cls.Point}></div>
                                <div className={cls.ListItem}>
                                    <strong>Your friends join the game</strong>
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
                </div>
            ) : (
                <div ref={pageRef} className={cls.ReferralContent}>
                    <Lottie
                        animationData={happyFace}
                        className={cls.AnimatedEmojiReferals}
                    ></Lottie>
                    <h1 className={cls.ReferalTitle}>Invite Friends</h1>
                    <div className={cls.RewardsBox}>
                        <span className={cls.RewardsCurrency}>
                            <CurrencyIcon className={cls.currencyIcon} />
                            {Math.floor(claimBalance.claimEarnings)}
                        </span>
                        <Button
                            className={classNames(cls.ClaimButton, {
                                [cls.Disabled]: claimBalance.claimEarnings < 1,
                            })}
                            onClick={handleClaimClick}
                        >
                            Claim
                        </Button>
                    </div>
                    <p>
                        Score {claimBalance.friendPercent}% from buddies +{" "}
                        {claimBalance.friendOfFriendPercent}% from their
                        referrals
                    </p>
                    <p>Get a 🍪 play pass for each friend.</p>

                    <h2 className={cls.ReferralCount}>
                        {friendsArray.length} friend
                        {friendsArray.length > 1 && "s"}
                    </h2>
                    {friendsArray.map((friend: FriendsArray, index: number) => (
                        <div key={index} className={cls.ReferralItem}>
                            <img
                                src={friend.avatar}
                                alt={friend.username}
                                className={cls.ReferralImage}
                            />
                            <div className={cls.NameAndReferalsContainer}>
                                <span className={cls.ReferralName}>
                                    {friend.username}
                                </span>
                                <span className={cls.ReferralCount}>
                                    <FriendIcon className={cls.FriendIcon} />{" "}
                                    {friend.totalFriends}
                                </span>
                            </div>
                            <span className={cls.ReferralCurrency}>
                                {Math.floor(friend.balance)} FL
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
                //real app name
                referalLink={generateReferalLink("FluCryptoBot/app")}
            />
        </div>
    );
};

export default FriendsPage;
