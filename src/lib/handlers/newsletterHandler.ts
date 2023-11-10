import { axiosClient } from "../utlis/axiosClient";

type NewsletterProps = {
  email: string;
};

export const subscribeToNewsletter = async ({
  data,
}: {
  data: NewsletterProps;
}): Promise<NewsletterProps> => {
  try {
    const response = await axiosClient.post(`/public/news-letters`, data, {
      headers: {
        "Content-Type": "application/json",
      },
    });
    // console.info({ response })
    return response.data;
  } catch (error) {
    console.error({ error });
    throw new Error("An error occured. Please try again.");
  }
};
